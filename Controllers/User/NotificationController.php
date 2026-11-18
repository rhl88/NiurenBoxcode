<?php

namespace App\Apps\NiurenBoxcode\Controllers\User;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Notification;
use App\Apps\NiurenBoxcode\Models\NotificationPreference;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * 盒码 · 用户通知控制器
 * 处理用户中心的站内信通知功能
 */
class NotificationController extends Controller
{
    use ResponseTrait;

    /**
     * 通知中心 - 页面
     */
    public function index()
    {
        return view('niuren.boxcode::User.notifications');
    }

    /**
     * 通知分页列表（API）
     */
    public function list(Request $request)
    {
        $userId = auth()->id();

        $query = Notification::forUser($userId)->orderByDesc('id');

        // 按类型筛选
        if ($request->filled('type')) {
            $query->where('type', $request->integer('type'));
        }

        // 按已读/未读筛选
        if ($request->filled('is_read')) {
            $query->where('is_read', $request->integer('is_read'));
        }

        $notifications = $query->paginate($request->integer('limit', 20));

        $items = $notifications->getCollection()->map(function ($n) {
            return [
                'id'           => $n->id,
                'type'         => $n->type,
                'type_name'    => $this->typeName($n->type),
                'title'        => $n->title,
                'content'      => $n->content,
                'related_type' => $n->related_type,
                'related_id'   => $n->related_id,
                'is_read'      => $n->is_read,
                'create_time'  => $n->create_time?->format('Y-m-d H:i:s'),
            ];
        });

        return $this->apiPaginate($items, $notifications->total(), $notifications->currentPage(), $notifications->lastPage());
    }

    /**
     * 未读通知数量（API）
     */
    public function unreadCount()
    {
        $count = Notification::forUser(auth()->id())->unread()->count();

        return $this->apiSuccess(['count' => $count]);
    }

    /**
     * 标记单条已读（API）
     */
    public function markRead($id)
    {
        Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->update(['is_read' => 1, 'read_time' => now()]);

        return $this->apiSuccess(null, '已标记已读');
    }

    /**
     * 标记全部已读（API）
     */
    public function markAllRead()
    {
        Notification::forUser(auth()->id())->unread()->update([
            'is_read'   => 1,
            'read_time' => now(),
        ]);

        return $this->apiSuccess(null, '已全部标记已读');
    }

    /**
     * 删除通知（API）
     */
    public function destroy($id)
    {
        Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return $this->apiSuccess(null, '已删除');
    }

    /**
     * 通知类型中文名
     */
    private function typeName(int $type): string
    {
        return match ($type) {
            Notification::TYPE_AUDIT          => '审核结果',
            Notification::TYPE_UPDATE         => '软件更新',
            Notification::TYPE_ANNOUNCEMENT   => '系统公告',
            Notification::TYPE_COMMENT_REPLY  => '评论回复',
            Notification::TYPE_REPORT         => '举报处理',
            Notification::TYPE_DEV_APPLY      => '入驻审核',
            Notification::TYPE_VERSION_TAKEDOWN => '版本下架',
            default                           => '其他',
        };
    }

    /**
     * 获取通知偏好设置（API）
     */
    public function getPrefs()
    {
        $prefs = NotificationPreference::getByUser(auth()->id());

        return $this->apiSuccess([
            'prefs'        => $prefs['prefs'],
            'email_notify' => $prefs['email_notify'],
            'types'        => $this->typeLabels(),
        ]);
    }

    /**
     * 更新通知偏好设置（API）
     */
    public function updatePrefs(Request $request)
    {
        $request->validate([
            'prefs'        => 'required|array',
            'email_notify' => 'boolean',
        ]);

        NotificationPreference::upsertByUser(
            auth()->id(),
            $request->input('prefs'),
            $request->boolean('email_notify', false)
        );

        return $this->apiSuccess(null, '偏好设置已保存');
    }

    /**
     * 通知类型标签映射（含中文名和描述）
     */
    private function typeLabels(): array
    {
        return [
            ['type' => Notification::TYPE_AUDIT, 'name' => '审核结果', 'desc' => '软件审核通过或被驳回时通知'],
            ['type' => Notification::TYPE_UPDATE, 'name' => '软件更新', 'desc' => '收藏的软件发布新版本时通知'],
            ['type' => Notification::TYPE_ANNOUNCEMENT, 'name' => '系统公告', 'desc' => '平台重要公告推送'],
            ['type' => Notification::TYPE_COMMENT_REPLY, 'name' => '评论回复', 'desc' => '你的评论收到回复时通知'],
            ['type' => Notification::TYPE_REPORT, 'name' => '举报处理', 'desc' => '你提交的举报有处理结果时通知'],
            ['type' => Notification::TYPE_DEV_APPLY, 'name' => '入驻审核', 'desc' => '开发者入驻申请审核结果'],
            ['type' => Notification::TYPE_VERSION_TAKEDOWN, 'name' => '版本下架', 'desc' => '软件版本被管理员下架时通知'],
        ];
    }
}