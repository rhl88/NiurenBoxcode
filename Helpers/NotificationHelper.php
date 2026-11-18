<?php

namespace App\Apps\NiurenBoxcode\Helpers;

use App\Apps\NiurenBoxcode\Models\Notification;
use App\Apps\NiurenBoxcode\Models\NotificationPreference;
use App\Apps\NiurenBoxcode\Jobs\SendEmailNotification;

/**
 * 盒码 · 通知发送辅助类
 *
 * 提供静态方法在各业务场景中发送通知（站内信 + 邮件）
 * 所有公开方法均返回 void，发送失败时静默记录日志，不抛异常打断主流程
 */
class NotificationHelper
{
    /**
     * 发送审核结果通知
     *
     * @param int    $userId   开发者用户ID
     * @param string $softName 软件名称
     * @param string $slug     软件标识
     * @param bool   $passed   审核是否通过
     * @param string $remark   审核备注（驳回原因等）
     */
    public static function sendAuditResult(int $userId, string $softName, string $slug, bool $passed, string $remark = ''): void
    {
        $title = $passed ? "软件「{$softName}」审核通过" : "软件「{$softName}」审核未通过";
        $content = $passed
            ? "您提交的软件「{$softName}」已通过审核，现已公开上架。"
            : "您提交的软件「{$softName}」未通过审核。驳回原因：{$remark}";

        self::create($userId, Notification::TYPE_AUDIT, $title, $content, 'software', $slug);
    }

    /**
     * 发送软件更新提醒（收藏者收到）
     *
     * @param array  $userIds   收藏者用户ID数组
     * @param string $softName  软件名称
     * @param string $slug      软件标识
     * @param string $versionNo 新版本号
     */
    public static function sendUpdateReminder(array $userIds, string $softName, string $slug, string $versionNo): void
    {
        $title = "您收藏的「{$softName}」发布了新版本";
        $content = "软件「{$softName}」已更新至 v{$versionNo}，点击查看更新内容。";

        self::batchCreate($userIds, Notification::TYPE_UPDATE, $title, $content, 'software', $slug);
    }

    /**
     * 发送系统公告
     *
     * @param string $title   公告标题
     * @param string $content 公告内容
     */
    public static function sendAnnouncement(string $title, string $content): void
    {
        self::create(0, Notification::TYPE_ANNOUNCEMENT, $title, $content, '', '');
    }

    /**
     * 发送评论回复通知
     *
     * @param int    $repliedUserId 被回复用户ID
     * @param string $softName      软件名称
     * @param string $slug          软件标识
     * @param string $replyContent  回复内容摘要
     */
    public static function sendCommentReply(int $repliedUserId, string $softName, string $slug, string $replyContent): void
    {
        $title = "您的评论收到了回复";
        $content = "在软件「{$softName}」中，有人回复了您的评论：「{$replyContent}」";

        self::create($repliedUserId, Notification::TYPE_COMMENT_REPLY, $title, $content, 'software', $slug);
    }

    /**
     * 发送举报处理通知
     *
     * @param int    $userId   被通知用户ID（举报人或被举报方）
     * @param string $softName 软件名称
     * @param string $result   处理结果描述
     */
    public static function sendReportResult(int $userId, string $softName, string $result): void
    {
        $title = "举报处理结果通知";
        $content = "关于软件「{$softName}」的举报已有处理结果：{$result}";

        self::create($userId, Notification::TYPE_REPORT, $title, $content, 'software', $softName);
    }

    /**
     * 发送入驻审核通知
     *
     * @param int    $userId  申请人用户ID
     * @param bool   $passed  审核是否通过
     * @param string $remark  备注信息
     */
    public static function sendDevApplyResult(int $userId, bool $passed, string $remark = ''): void
    {
        $title = $passed ? '开发者入驻申请已通过' : '开发者入驻申请未通过';
        $content = $passed
            ? '恭喜！您的开发者入驻申请已通过审核，现在可以开始上架软件了。'
            : "您的开发者入驻申请未通过审核。原因：{$remark}。30天后可重新申请。";

        self::create($userId, Notification::TYPE_DEV_APPLY, $title, $content, 'developer', '');
    }

    /**
     * 发送版本下架通知
     *
     * @param int    $userId    开发者用户ID
     * @param string $softName  软件名称
     * @param string $versionNo 版本号
     * @param string $reason    下架原因
     */
    public static function sendVersionTakedown(int $userId, string $softName, string $versionNo, string $reason): void
    {
        $title = "版本 v{$versionNo} 已被下架";
        $content = "您的软件「{$softName}」版本 v{$versionNo} 已被下架。原因：{$reason}。请修复问题后重新提交。";

        self::create($userId, Notification::TYPE_VERSION_TAKEDOWN, $title, $content, 'version', $softName);
    }

    /**
     * 创建单条通知
     */
    private static function create(int $userId, int $type, string $title, string $content, string $relatedType, string $relatedId): void
    {
        // user_id=0 为系统公告，不检查偏好
        if ($userId > 0 && ! NotificationPreference::isTypeEnabled($userId, $type)) {
            return;
        }

        try {
            Notification::create([
                'user_id'      => $userId,
                'type'         => $type,
                'title'        => $title,
                'content'      => $content,
                'related_type' => $relatedType,
                'related_id'   => $relatedId,
                'is_read'      => 0,
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("盒码通知发送失败: type={$type}, userId={$userId}, err=" . $e->getMessage());
        }

        // 邮件通知分发
        self::dispatchEmailJob($userId, $title, $content, $relatedType, $relatedId);
    }

    /**
     * 批量创建通知
     */
    private static function batchCreate(array $userIds, int $type, string $title, string $content, string $relatedType, string $relatedId): void
    {
        if (empty($userIds)) {
            return;
        }

        // 过滤掉已关闭该类型通知的用户
        $filteredUserIds = NotificationPreference::filterEnabledUsers($userIds, $type);
        if (empty($filteredUserIds)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [];
        foreach ($filteredUserIds as $uid) {
            $rows[] = [
                'user_id'      => $uid,
                'type'         => $type,
                'title'        => $title,
                'content'      => $content,
                'related_type' => $relatedType,
                'related_id'   => $relatedId,
                'is_read'      => 0,
                'create_time'  => $now,
                'update_time'  => $now,
            ];
        }

        try {
            Notification::insert($rows);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("盒码批量通知发送失败: type={$type}, err=" . $e->getMessage());
        }

        // 邮件通知分发（批量）
        self::dispatchEmailJob($filteredUserIds, $title, $content, $relatedType, $relatedId);
    }

    /**
     * 分发邮件通知 Job（仅对开启了 email_notify 的用户）
     */
    private static function dispatchEmailJob(int|array $userIds, string $title, string $content, string $relatedType, string $relatedId): void
    {
        try {
            $ids = is_array($userIds) ? $userIds : [$userIds];
            // 过滤掉系统用户(user_id=0)
            $ids = array_filter($ids, fn($id) => $id > 0);
            if (empty($ids)) {
                return;
            }

            // 筛选开启邮件通知的用户（批量查询，避免逐用户 N+1）
            $emailEnabledIds = NotificationPreference::filterEmailEnabledUsers($ids);

            if (empty($emailEnabledIds)) {
                return;
            }

            // 构建相关页面链接
            $link = self::buildNotificationLink($relatedType, $relatedId);

            SendEmailNotification::dispatch(
                count($emailEnabledIds) === 1 ? $emailEnabledIds[0] : $emailEnabledIds,
                $title,
                $content,
                $link
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("盒码邮件Job分发失败: err=" . $e->getMessage());
        }
    }

    /**
     * 构建通知相关链接
     */
    private static function buildNotificationLink(string $relatedType, string $relatedId): string
    {
        if (empty($relatedType) || empty($relatedId)) {
            return '';
        }

        $baseUrl = config('app.url', '');
        if ($relatedType === 'software') {
            return rtrim($baseUrl, '/') . '/software/' . $relatedId;
        }
        if ($relatedType === 'developer') {
            return rtrim($baseUrl, '/') . '/user/niuren/boxcode/developer/apply';
        }

        return '';
    }
}