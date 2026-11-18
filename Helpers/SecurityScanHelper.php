<?php

namespace App\Apps\NiurenBoxcode\Helpers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

/**
 * 盒码 · 安全扫描辅助类
 *
 * 支持 VirusTotal API 和 ClamAV 两种扫描引擎。
 * 扫描策略：优先 VirusTotal，不可用时降级 ClamAV。
 * 所有方法均返回扫描结果数组，不抛异常。
 */
class SecurityScanHelper
{
    /** 扫描结果常量 */
    public const RESULT_CLEAN = 'clean';         // 无威胁
    public const RESULT_LOW_RISK = 'low_risk';   // 低风险
    public const RESULT_HIGH_RISK = 'high_risk'; // 高风险
    public const RESULT_UNKNOWN = 'unknown';     // 无法扫描（服务不可用等）

    /** 风险等级映射 */
    public const RISK_LEVELS = [
        self::RESULT_CLEAN     => 0,
        self::RESULT_LOW_RISK  => 1,
        self::RESULT_HIGH_RISK => 2,
        self::RESULT_UNKNOWN   => -1,
    ];

    /** VirusTotal API 返回恶意引擎数阈值 */
    private const VT_LOW_RISK_THRESHOLD = 1;   // >=1 个引擎报毒 → 低风险
    private const VT_HIGH_RISK_THRESHOLD = 5;  // >=5 个引擎报毒 → 高风险

    /**
     * 扫描文件
     *
     * @param string $filePath 文件绝对路径
     * @param string $fileName 文件名（用于展示）
     * @return array {result, engine, positives, total, permalink, message}
     */
    public static function scan(string $filePath, string $fileName = ''): array
    {
        if (! file_exists($filePath) || ! is_readable($filePath)) {
            return self::makeResult(self::RESULT_UNKNOWN, 'file_unreadable', 0, 0, '', '文件不可读');
        }

        // 优先尝试 VirusTotal
        if (self::isVirusTotalEnabled()) {
            $result = self::scanWithVirusTotal($filePath, $fileName);
            if ($result['result'] !== self::RESULT_UNKNOWN) {
                return $result;
            }
            Log::info("盒码安全扫描: VirusTotal 不可用，降级至 ClamAV");
        }

        // 降级至 ClamAV
        if (self::isClamAvEnabled()) {
            return self::scanWithClamAv($filePath, $fileName);
        }

        return self::makeResult(self::RESULT_UNKNOWN, 'no_scanner', 0, 0, '', '无可用扫描引擎');
    }

    /**
     * VirusTotal 扫描
     */
    private static function scanWithVirusTotal(string $filePath, string $fileName): array
    {
        $apiKey = Config::get('apps.niuren.boxcode.virustotal_api_key', '');
        if (empty($apiKey)) {
            return self::makeResult(self::RESULT_UNKNOWN, 'vt_no_key', 0, 0, '', 'VirusTotal API Key 未配置');
        }

        $fileSize = filesize($filePath);

        try {
            // 大于 32MB 使用大文件上传端点
            if ($fileSize > 32 * 1024 * 1024) {
                $uploadUrl = self::getVtLargeUploadUrl($apiKey);
                if (! $uploadUrl) {
                    return self::makeResult(self::RESULT_UNKNOWN, 'vt_large_fail', 0, 0, '', 'VirusTotal 大文件上传端点获取失败');
                }
                $analysisId = self::uploadToVt($uploadUrl, $filePath, $fileName);
            } else {
                $analysisId = self::uploadToVt('https://www.virustotal.com/api/v3/files', $filePath, $fileName);
            }

            if (! $analysisId) {
                return self::makeResult(self::RESULT_UNKNOWN, 'vt_upload_fail', 0, 0, '', 'VirusTotal 文件上传失败');
            }

            // 轮询等待分析结果（最多等待30秒）
            return self::pollVtAnalysis($apiKey, $analysisId);
        } catch (\Throwable $e) {
            Log::warning("盒码安全扫描 VirusTotal 异常: " . $e->getMessage());

            return self::makeResult(self::RESULT_UNKNOWN, 'vt_exception', 0, 0, '', 'VirusTotal 扫描异常: ' . $e->getMessage());
        }
    }

    /**
     * ClamAV 扫描
     */
    private static function scanWithClamAv(string $filePath, string $fileName): array
    {
        $socketPath = Config::get('apps.niuren.boxcode.clamav_socket', 'unix:///var/run/clamav/clamd.ctl');
        $host = Config::get('apps.niuren.boxcode.clamav_host', '');
        $port = Config::get('apps.niuren.boxcode.clamav_port', 3310);

        try {
            // 优先尝试 Unix Socket
            if (str_starts_with($socketPath, 'unix://')) {
                $socket = @stream_socket_client($socketPath, $errno, $errstr, 10);
            } elseif (! empty($host)) {
                $socket = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 10);
            } else {
                return self::makeResult(self::RESULT_UNKNOWN, 'clamav_no_config', 0, 0, '', 'ClamAV 未配置');
            }

            if (! $socket) {
                return self::makeResult(self::RESULT_UNKNOWN, 'clamav_connect_fail', 0, 0, '', 'ClamAV 服务连接失败');
            }

            // 发送 INSTREAM 扫描命令（ClamAV 协议：z 前缀 + NUL 结尾）
            $chunkSize = 8192;
            fwrite($socket, "zINSTREAM\0");
            $handle = fopen($filePath, 'rb');
            while (! feof($handle)) {
                $chunk = fread($handle, $chunkSize);
                $size = pack('N', strlen($chunk));
                fwrite($socket, $size . $chunk);
            }
            fclose($handle);
            // 发送零长度表示结束
            fwrite($socket, pack('N', 0));

            // 读取响应
            $response = '';
            while (! feof($socket)) {
                $response .= fgets($socket, 1024);
            }
            fclose($socket);

            $response = trim($response);

            // 解析响应: "stream: OK" 表示无威胁，否则包含病毒名
            if (str_contains($response, 'OK')) {
                return self::makeResult(self::RESULT_CLEAN, 'clamav', 0, 0, '', '未检测到威胁');
            } elseif (str_contains($response, 'FOUND')) {
                // 格式: stream: VirusName FOUND
                return self::makeResult(self::RESULT_HIGH_RISK, 'clamav', 1, 1, '', '检测到病毒: ' . $response);
            }

            return self::makeResult(self::RESULT_UNKNOWN, 'clamav', 0, 0, '', 'ClamAV 返回异常: ' . $response);
        } catch (\Throwable $e) {
            Log::warning("盒码安全扫描 ClamAV 异常: " . $e->getMessage());

            return self::makeResult(self::RESULT_UNKNOWN, 'clamav_exception', 0, 0, '', 'ClamAV 扫描异常');
        }
    }

    /**
     * 上传文件至 VirusTotal
     *
     * 使用 CURLFile 由 curl 流式读取文件并自动编码 multipart，
     * 避免 file_get_contents 全量读入内存导致大文件 OOM。
     *
     * @return string|null analysis_id
     */
    private static function uploadToVt(string $url, string $filePath, string $fileName): ?string
    {
        $apiKey = Config::get('apps.niuren.boxcode.virustotal_api_key', '');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => [
                'file' => new \CURLFile($filePath, 'application/octet-stream', $fileName ?: basename($filePath)),
            ],
            CURLOPT_HTTPHEADER     => [
                'x-apikey: ' . $apiKey,
                'Accept: application/json',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 120,
            CURLOPT_CONNECTTIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            Log::warning("盒码安全扫描: VirusTotal 上传失败, HTTP={$httpCode}, err=" . ($curlError ?: $response));

            return null;
        }

        $data = json_decode($response, true);

        return $data['data']['id'] ?? null;
    }

    /**
     * 获取 VirusTotal 大文件上传 URL
     */
    private static function getVtLargeUploadUrl(string $apiKey): ?string
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => 'https://www.virustotal.com/api/v3/files/upload_url',
            CURLOPT_HTTPHEADER     => ['x-apikey: ' . $apiKey, 'Accept: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        $data = json_decode($response, true);

        return $data['data'] ?? null;
    }

    /**
     * 轮询 VirusTotal 分析结果
     */
    private static function pollVtAnalysis(string $apiKey, string $analysisId): array
    {
        $maxAttempts = 6;
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            sleep(5);
            $attempt++;

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => "https://www.virustotal.com/api/v3/analyses/{$analysisId}",
                CURLOPT_HTTPHEADER     => ['x-apikey: ' . $apiKey, 'Accept: application/json'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                continue;
            }

            $data = json_decode($response, true);
            $status = $data['data']['attributes']['status'] ?? '';

            if ($status === 'completed') {
                $stats = $data['data']['attributes']['stats'] ?? [];
                $malicious = $stats['malicious'] ?? 0;
                $suspicious = $stats['suspicious'] ?? 0;
                $total = array_sum($stats);
                $positives = $malicious + $suspicious;
                $permalink = self::buildVtPermalink($data);

                // 判断风险等级
                if ($positives >= self::VT_HIGH_RISK_THRESHOLD) {
                    $result = self::RESULT_HIGH_RISK;
                } elseif ($positives >= self::VT_LOW_RISK_THRESHOLD) {
                    $result = self::RESULT_LOW_RISK;
                } else {
                    $result = self::RESULT_CLEAN;
                }

                return self::makeResult(
                    $result,
                    'virustotal',
                    $positives,
                    $total,
                    $permalink,
                    "{$positives}/{$total} 引擎报毒"
                );
            }
        }

        // 超时未完成，标记为未知
        return self::makeResult(self::RESULT_UNKNOWN, 'virustotal', 0, 0, '', 'VirusTotal 分析超时未完成');
    }

    /**
     * 构建 VirusTotal 永久链接
     */
    private static function buildVtPermalink(array $data): string
    {
        $fileId = $data['meta']['file_info']['sha256'] ?? '';

        return $fileId ? "https://www.virustotal.com/gui/file/{$fileId}/detection" : '';
    }

    /**
     * 构造结果数组
     */
    private static function makeResult(string $result, string $engine, int $positives, int $total, string $permalink, string $message): array
    {
        return [
            'result'     => $result,
            'engine'     => $engine,
            'positives'  => $positives,
            'total'      => $total,
            'permalink'  => $permalink,
            'message'    => $message,
            'risk_level' => self::RISK_LEVELS[$result] ?? -1,
        ];
    }

    /**
     * VirusTotal 是否已配置
     */
    private static function isVirusTotalEnabled(): bool
    {
        return ! empty(Config::get('apps.niuren.boxcode.virustotal_api_key', ''));
    }

    /**
     * ClamAV 是否已配置
     */
    private static function isClamAvEnabled(): bool
    {
        $socket = Config::get('apps.niuren.boxcode.clamav_socket', '');
        $host = Config::get('apps.niuren.boxcode.clamav_host', '');

        return ! empty($socket) || ! empty($host);
    }
}