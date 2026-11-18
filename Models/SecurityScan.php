<?php

namespace App\Apps\NiurenBoxcode\Models;

use App\Models\BaseModel;

/**
 * 盒码 · 安全扫描记录模型
 */
class SecurityScan extends BaseModel
{
    protected $table = 'app_niuren_boxcode_security_scans';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    /** 扫描结果常量 */
    public const RESULT_CLEAN = 'clean';
    public const RESULT_LOW_RISK = 'low_risk';
    public const RESULT_HIGH_RISK = 'high_risk';
    public const RESULT_UNKNOWN = 'unknown';
    public const RESULT_SCANNING = 'scanning';

    protected $fillable = [
        'software_id', 'version_id', 'file_path', 'file_hash',
        'scan_engine', 'scan_result', 'positives', 'total_engines',
        'permalink', 'message',
    ];

    protected $casts = [
        'software_id' => 'integer',
        'version_id' => 'integer',
        'positives' => 'integer',
        'total_engines' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 获取软件最新扫描结果
     */
    public static function latestForSoftware(int $softwareId): ?self
    {
        return self::where('software_id', $softwareId)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * 获取版本最新扫描结果
     */
    public static function latestForVersion(int $versionId): ?self
    {
        return self::where('version_id', $versionId)
            ->orderByDesc('id')
            ->first();
    }

    /**
     * 判断扫描结果是否为安全
     */
    public function isThreat(): bool
    {
        return in_array($this->scan_result, [self::RESULT_HIGH_RISK, self::RESULT_LOW_RISK], true);
    }

    /**
     * 扫描结果中文名
     */
    public static function resultLabel(string $result): string
    {
        return match ($result) {
            self::RESULT_CLEAN     => '安全',
            self::RESULT_LOW_RISK  => '低风险',
            self::RESULT_HIGH_RISK => '高风险',
            self::RESULT_UNKNOWN   => '未扫描',
            self::RESULT_SCANNING  => '扫描中',
            default                => '未知',
        };
    }
}