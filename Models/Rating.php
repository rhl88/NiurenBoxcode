<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 评分模型
 */
class Rating extends BaseModel
{
    protected $table = 'app_niuren_boxcode_ratings';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = ['user_id', 'software_id', 'score'];

    protected $casts = [
        'user_id' => 'integer',
        'software_id' => 'integer',
        'score' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}