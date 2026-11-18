<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 下载日志模型
 */
class DownloadLog extends BaseModel
{
    protected $table = 'app_niuren_boxcode_download_logs';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = null;

    protected $fillable = [
        'software_id', 'version_id', 'user_id', 'download_type', 'ip', 'user_agent',
    ];

    protected $casts = [
        'software_id' => 'integer',
        'version_id' => 'integer',
        'user_id' => 'integer',
        'download_type' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}