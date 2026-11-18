<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 收藏模型
 */
class Favorite extends BaseModel
{
    protected $table = 'app_niuren_boxcode_favorites';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'software_id'];

    protected $casts = [
        'user_id' => 'integer',
        'software_id' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}