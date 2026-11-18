<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 通知偏好设置模型
 *
 * prefs 字段为 JSON 格式，存储各通知类型的开关状态：
 *   {"1":true,"2":true,"3":false,...}
 * 键为通知类型常量值，值为是否启用。
 */
class NotificationPreference extends BaseModel
{
    protected $table = 'app_niuren_boxcode_notification_prefs';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'user_id', 'prefs', 'email_notify',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'prefs' => 'array',
        'email_notify' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 获取某用户的通知偏好，不存在则返回全部启用的默认偏好
     */
    public static function getByUser(int $userId): array
    {
        $record = self::where('user_id', $userId)->first();
        if ($record) {
            return [
                'prefs' => $record->prefs ?: self::defaultPrefs(),
                'email_notify' => (bool) $record->email_notify,
            ];
        }

        return [
            'prefs' => self::defaultPrefs(),
            'email_notify' => false,
        ];
    }

    /**
     * 更新或创建用户通知偏好
     */
    public static function upsertByUser(int $userId, array $prefs, bool $emailNotify = false): void
    {
        self::updateOrCreate(
            ['user_id' => $userId],
            [
                'prefs' => $prefs,
                'email_notify' => $emailNotify ? 1 : 0,
            ]
        );
    }

    /**
     * 检查用户是否开启了指定类型的通知（不存在记录时默认视为开启）
     */
    public static function isTypeEnabled(int $userId, int $type): bool
    {
        $record = self::where('user_id', $userId)->first();
        if (! $record || ! $record->prefs) {
            return true; // 无记录时默认全部开启
        }
        $prefs = $record->prefs;

        return isset($prefs[(string) $type]) ? (bool) $prefs[(string) $type] : true;
    }

    /**
     * 获取开启了指定通知类型的用户ID列表
     *
     * @param array $userIds 候选用户ID
     * @param int   $type    通知类型
     * @return array 过滤后的用户ID
     */
    public static function filterEnabledUsers(array $userIds, int $type): array
    {
        if (empty($userIds)) {
            return [];
        }

        // 查询这些用户的偏好记录
        $disabledUsers = self::whereIn('user_id', $userIds)
            ->get()
            ->filter(function ($record) use ($type) {
                $prefs = $record->prefs;

                return isset($prefs[(string) $type]) && ! $prefs[(string) $type];
            })
            ->pluck('user_id')
            ->toArray();

        // 移除已关闭该类型通知的用户
        return array_values(array_diff($userIds, $disabledUsers));
    }

    /**
     * 检查用户是否开启了邮件通知
     */
    public static function isEmailNotifyEnabled(int $userId): bool
    {
        $record = self::where('user_id', $userId)->first();
        if (! $record) {
            return false;
        }

        return (bool) $record->email_notify;
    }

    /**
     * 批量筛选开启了邮件通知的用户ID（单条查询，避免 N+1）
     *
     * 与 isEmailNotifyEnabled 语义一致：无偏好记录或 email_notify=0 均视为未开启。
     * 返回结果保持入参顺序。
     *
     * @param array $userIds 候选用户ID
     * @return array 已开启邮件通知的用户ID
     */
    public static function filterEmailEnabledUsers(array $userIds): array
    {
        if (empty($userIds)) {
            return [];
        }

        $enabledIds = self::whereIn('user_id', $userIds)
            ->where('email_notify', 1)
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
        $enabledSet = array_flip($enabledIds);

        $result = [];
        foreach ($userIds as $uid) {
            $uid = (int) $uid;
            if (isset($enabledSet[$uid])) {
                $result[] = $uid;
            }
        }

        return $result;
    }

    /**
     * 默认偏好：全部通知类型开启
     */
    private static function defaultPrefs(): array
    {
        return [
            (string) Notification::TYPE_AUDIT => true,
            (string) Notification::TYPE_UPDATE => true,
            (string) Notification::TYPE_ANNOUNCEMENT => true,
            (string) Notification::TYPE_COMMENT_REPLY => true,
            (string) Notification::TYPE_REPORT => true,
            (string) Notification::TYPE_DEV_APPLY => true,
            (string) Notification::TYPE_VERSION_TAKEDOWN => true,
        ];
    }
}