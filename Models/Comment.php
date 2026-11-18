<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 评论模型
 */
class Comment extends BaseModel
{
    protected $table = 'app_niuren_boxcode_comments';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'software_id', 'user_id', 'parent_id', 'reply_to_user_id',
        'content', 'status', 'ip',
    ];

    protected $casts = [
        'software_id' => 'integer',
        'user_id' => 'integer',
        'parent_id' => 'integer',
        'reply_to_user_id' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 显示中 */
    public function scopeVisible($query)
    {
        return $query->where('status', 1);
    }

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }

    /** 子回复 */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }
}