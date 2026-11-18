<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 软件模型
 */
class Software extends BaseModel
{
    protected $table = 'app_niuren_boxcode_software';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'name', 'slug', 'category_id', 'platform_category_id', 'platform',
        'icon', 'summary', 'description', 'has_source_code', 'open_source_license',
        'dev_environment', 'compile_guide', 'source_usage_guide', 'disclaimer',
        'website', 'demo_url', 'video_url', 'supported_languages', 'dev_language',
        'download_count', 'source_download_count', 'favorite_count', 'comment_count',
        'rating_avg', 'rating_count', 'view_count', 'developer_id',
        'audit_status', 'audit_remark', 'audit_user_id', 'audit_time',
        'status', 'is_featured', 'sort',
        'seo_title', 'seo_keywords', 'seo_description',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'platform_category_id' => 'integer',
        'has_source_code' => 'integer',
        'download_count' => 'integer',
        'source_download_count' => 'integer',
        'favorite_count' => 'integer',
        'comment_count' => 'integer',
        'rating_avg' => 'float',
        'rating_count' => 'integer',
        'view_count' => 'integer',
        'developer_id' => 'integer',
        'audit_status' => 'integer',
        'audit_user_id' => 'integer',
        'status' => 'integer',
        'is_featured' => 'integer',
        'sort' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'audit_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 审核通过且启用 */
    public function scopePublished($query)
    {
        return $query->where('audit_status', 1)->where('status', 1);
    }

    /** 待审核 */
    public function scopePendingAudit($query)
    {
        return $query->where('audit_status', 0);
    }

    /** 推荐 */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }

    /** 关联分类 */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /** 关联开发者 */
    public function developer()
    {
        return $this->belongsTo(Developer::class, 'developer_id', 'id');
    }

    /** 关联版本 */
    public function versions()
    {
        return $this->hasMany(SoftwareVersion::class, 'software_id', 'id');
    }

    /** 关联当前版本 */
    public function currentVersion()
    {
        return $this->hasOne(SoftwareVersion::class, 'software_id', 'id')
            ->where('is_current', 1);
    }

    /** 关联截图 */
    public function screenshots()
    {
        return $this->hasMany(SoftwareScreenshot::class, 'software_id', 'id');
    }

    /** 关联标签 */
    public function tags()
    {
        return $this->hasMany(SoftwareTag::class, 'software_id', 'id');
    }
}