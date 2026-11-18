<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 站内信通知模型
 *
 * 通知类型常量：
 *   1=审核结果  2=软件更新  3=系统公告
 *   4=评论回复  5=举报处理  6=入驻审核  7=版本下架
 */
class Notification extends BaseModel
{
    protected $table = 'app_niuren_boxcode_notifications';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    /** 审核结果通知 */
    public const TYPE_AUDIT = 1;

    /** 软件更新提醒 */
    public const TYPE_UPDATE = 2;

    /** 系统公告 */
    public const TYPE_ANNOUNCEMENT = 3;

    /** 评论回复通知 */
    public const TYPE_COMMENT_REPLY = 4;

    /** 举报处理通知 */
    public const TYPE_REPORT = 5;

    /** 入驻审核通知 */
    public const TYPE_DEV_APPLY = 6;

    /** 版本下架通知 */
    public const TYPE_VERSION_TAKEDOWN = 7;

    protected $fillable = [
        'user_id', 'type', 'title', 'content',
        'related_type', 'related_id', 'is_read', 'read_time',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'type' => 'integer',
        'related_id' => 'integer',
        'is_read' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'read_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 未读 */
    public function scopeUnread($query)
    {
        return $query->where('is_read', 0);
    }

    /** 仅当前用户或全体公告 */
    public function scopeForUser($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere(function ($sq) {
                $sq->where('user_id', 0)->where('type', self::TYPE_ANNOUNCEMENT);
            });
        });
    }
}