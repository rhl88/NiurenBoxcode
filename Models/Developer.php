<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;
use Illuminate\Support\Facades\Crypt;

/**
 * 盒码 · 开发者模型
 */
class Developer extends BaseModel
{
    protected $table = 'app_niuren_boxcode_developers';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'user_id', 'identifier', 'name', 'type', 'avatar', 'slogan',
        'introduction', 'website', 'email', 'wechat', 'github',
        'enterprise_name', 'enterprise_license', 'real_name', 'id_card',
        'software_count', 'total_downloads', 'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'type' => 'integer',
        'software_count' => 'integer',
        'total_downloads' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 身份证号读取（兼容明文旧数据与加密新数据）
     */
    public function getIdCardAttribute($value): string
    {
        if (empty($value)) {
            return '';
        }
        if (strlen($value) < 100) {
            return $value;
        }
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value;
        }
    }

    /**
     * 身份证号写入（自动加密存储）
     */
    public function setIdCardAttribute($value): void
    {
        $this->attributes['id_card'] = empty($value) ? '' : Crypt::encryptString($value);
    }

    /** 启用中 */
    public function scopeEnabled($query)
    {
        return $query->where('status', 1);
    }

    /** 关联软件 */
    public function software()
    {
        return $this->hasMany(Software::class, 'developer_id', 'id');
    }
}