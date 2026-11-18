<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 软件版本模型
 */
class SoftwareVersion extends BaseModel
{
    protected $table = 'app_niuren_boxcode_software_versions';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'software_id', 'version_no', 'file_path', 'file_name', 'file_size', 'file_hash',
        'source_file_path', 'source_file_name', 'source_file_size', 'source_file_hash',
        'changelog', 'audit_status', 'audit_remark', 'audit_user_id', 'audit_time',
        'status', 'download_count', 'is_current',
    ];

    protected $casts = [
        'software_id' => 'integer',
        'file_size' => 'integer',
        'source_file_size' => 'integer',
        'audit_status' => 'integer',
        'audit_user_id' => 'integer',
        'status' => 'integer',
        'download_count' => 'integer',
        'is_current' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'audit_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 审核通过且启用 */
    public function scopePublished($query)
    {
        return $query->where('audit_status', 1)->where('status', 1);
    }

    /** 当前版本 */
    public function scopeCurrent($query)
    {
        return $query->where('is_current', 1);
    }

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}