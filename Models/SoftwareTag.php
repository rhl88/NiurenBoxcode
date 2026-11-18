<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 软件标签模型
 */
class SoftwareTag extends BaseModel
{
    protected $table = 'app_niuren_boxcode_software_tags';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = null;

    protected $fillable = ['software_id', 'tag_name', 'tag_slug'];

    protected $casts = [
        'software_id' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
    ];

    /** 关联软件 */
    public function software()
    {
        return $this->belongsTo(Software::class, 'software_id', 'id');
    }
}