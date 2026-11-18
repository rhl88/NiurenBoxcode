<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 软件分类模型
 */
class Category extends BaseModel
{
    protected $table = 'app_niuren_boxcode_categories';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'parent_id', 'name', 'slug', 'platform', 'icon',
        'description', 'sort', 'status',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 启用中的分类 */
    public function scopeEnabled($query)
    {
        return $query->where('status', 1);
    }

    /** 一级分类 */
    public function scopeTopLevel($query)
    {
        return $query->where('parent_id', 0);
    }

    /** 按平台筛选 */
    public function scopePlatform($query, string $platform)
    {
        return $query->where('platform', $platform);
    }

    /** 子分类 */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    /** 父分类 */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }
}