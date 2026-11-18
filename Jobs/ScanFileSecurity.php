<?php

namespace App\Apps\NiurenBoxcode\Jobs;

use App\Apps\NiurenBoxcode\Helpers\SecurityScanHelper;
use App\Apps\NiurenBoxcode\Models\SecurityScan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * 盒码 · 异步安全扫描任务
 *
 * 上传文件后投递至队列异步执行病毒扫描，避免阻塞主请求。
 */
class ScanFileSecurity implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param string $filePath  文件绝对路径
     * @param string $fileName  文件名（用于展示）
     * @param int    $scanId    SecurityScan 记录 ID
     */
    public function __construct(
        protected string $filePath,
        protected string $fileName,
        protected int    $scanId,
    ) {
    }

    /**
     * 执行安全扫描
     */
    public function handle(): void
    {
        // 查询扫描记录
        $record = SecurityScan::find($this->scanId);
        if (! $record) {
            Log::warning("盒码异步扫描: 记录不存在, scanId={$this->scanId}");
            return;
        }

        // 文件不存在则标记失败
        if (! file_exists($this->filePath)) {
            $record->update([
                'scan_engine'  => 'none',
                'scan_result'  => SecurityScan::RESULT_UNKNOWN,
                'message'      => '文件已被移除，无法扫描',
            ]);
            return;
        }

        // 执行扫描
        $result = SecurityScanHelper::scan($this->filePath, $this->fileName);

        // 更新扫描记录
        $record->update([
            'scan_engine'   => $result['engine'],
            'scan_result'   => $result['result'],
            'positives'     => $result['positives'],
            'total_engines' => $result['total'],
            'permalink'     => $result['permalink'] ?? '',
            'message'       => $result['message'],
        ]);

        // 高风险文件写入告警日志
        if ($result['result'] === SecurityScanHelper::RESULT_HIGH_RISK) {
            Log::warning(
                "盒码异步扫描: 高风险文件, scanId={$this->scanId}, name={$this->fileName}, " .
                "engine={$result['engine']}, positives={$result['positives']}/{$result['total']}"
            );
        }
    }
}