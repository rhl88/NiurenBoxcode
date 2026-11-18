<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 申诉模型
 */
class ReportAppeal extends BaseModel
{
    protected $table = 'app_niuren_boxcode_report_appeals';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'report_id', 'user_id', 'title', 'description', 'evidence',
        'review_status', 'review_remark', 'review_user_id', 'review_time',
    ];

    protected $casts = [
        'report_id' => 'integer',
        'user_id' => 'integer',
        'review_status' => 'integer',
        'review_user_id' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'review_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 待审核 */
    public function scopePending($query)
    {
        return $query->where('review_status', 0);
    }

    /** 关联举报 */
    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id', 'id');
    }
}