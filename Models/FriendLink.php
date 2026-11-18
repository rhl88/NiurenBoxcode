<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 友链模型
 */
class FriendLink extends BaseModel
{
    protected $table = 'app_niuren_boxcode_friend_links';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = ['name', 'url', 'logo', 'description', 'sort', 'status'];

    protected $casts = [
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 启用中 */
    public function scopeEnabled($query)
    {
        return $query->where('status', 1);
    }
}