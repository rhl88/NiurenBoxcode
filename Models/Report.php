<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 举报模型
 */
class Report extends BaseModel
{
    protected $table = 'app_niuren_boxcode_reports';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'user_id', 'software_id', 'report_type', 'title', 'description', 'evidence',
        'handle_status', 'penalty_level', 'handle_remark', 'handle_user_id', 'handle_time', 'ip',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'software_id' => 'integer',
        'report_type' => 'integer',
        'handle_status' => 'integer',
        'penalty_level' => 'integer',
        'handle_user_id' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'handle_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 待处理 */
    public function scopePending($query)
    {
        return $query->where('handle_status', 0);
    }

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}