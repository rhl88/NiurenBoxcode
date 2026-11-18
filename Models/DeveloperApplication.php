<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;
use Illuminate\Support\Facades\Crypt;

/**
 * 盒码 · 开发者入驻申请模型
 */
class DeveloperApplication extends BaseModel
{
    protected $table = 'app_niuren_boxcode_developer_applications';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    protected $fillable = [
        'user_id', 'type', 'identifier', 'name', 'slogan', 'introduction',
        'website', 'email', 'wechat', 'github', 'enterprise_name', 'enterprise_license',
        'real_name', 'id_card', 'expertise_areas', 'representative_works',
        'review_status', 'review_remark', 'review_user_id', 'review_time',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'type' => 'integer',
        'review_status' => 'integer',
        'review_user_id' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
        'review_time' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 身份证号读取（兼容明文旧数据与加密新数据）
     */
    public function getIdCardAttribute($value): string
    {
        if (empty($value)) {
            return '';
        }
        // 加密后的字符串长度大于100，明文身份证号不超过50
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

    /** 待审核 */
    public function scopePending($query)
    {
        return $query->where('review_status', 0);
    }
}