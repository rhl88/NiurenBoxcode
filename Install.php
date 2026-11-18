<?php

namespace App\Apps\NiurenBoxcode;

use App\Apps\NiurenBoxcode\Services\CacheService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 盒码 · 安装/卸载/升级脚本
 *
 * 配置组/配置项的注册与同步由框架（AppInstallerService::registerConfigGroups）全权负责，
 * 本脚本不再重复写入配置，仅承担：
 * - install()：迁移兜底 + 清理历史遗留的孤儿配置（旧版错误 code 格式）
 * - uninstall()：迁移回滚兜底 + 清理本应用私有缓存（禁止 Cache::flush 清空全站）
 * - upgrade()：增量迁移兜底 + 清理孤儿配置
 */
class Install
{
    /**
     * 应用 ID
     */
    private const APP_ID = 'niuren.boxcode';

    public function install(): void
    {
        $this->runMigrations();
        $this->cleanupOrphanConfigs();
    }

    public function uninstall(): void
    {
        $this->rollbackMigrations();

        // 仅清理本应用私有缓存，禁止 Cache::flush()（会清空全站所有应用缓存）
        CacheService::flushApp();
    }

    public function upgrade(string $fromVersion, string $toVersion): void
    {
        $this->runMigrations();
        $this->cleanupOrphanConfigs();
    }

    /**
     * 迁移兜底：直接 require 迁移文件并调用 up()，绕过 Artisan 路径解析问题
     */
    protected function runMigrations(): void
    {
        $files = glob(__DIR__ . '/Migrations/*.php') ?: [];

        foreach ($files as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (method_exists($migration, 'up')) {
                try {
                    $migration->up();
                    DB::table('migrations')->insert([
                        'migration' => $migrationName,
                        'batch' => DB::table('migrations')->max('batch') + 1,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('盒码应用迁移执行失败', [
                        'app' => self::APP_ID,
                        'file' => basename($file),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * 迁移回滚兜底：逆序调用 down()，并清理 migrations 记录
     */
    protected function rollbackMigrations(): void
    {
        $files = array_reverse(glob(__DIR__ . '/Migrations/*.php') ?: []);

        foreach ($files as $file) {
            $migrationName = pathinfo($file, PATHINFO_FILENAME);

            if (! DB::table('migrations')->where('migration', $migrationName)->exists()) {
                continue;
            }

            $migration = require $file;
            if (method_exists($migration, 'down')) {
                try {
                    $migration->down();
                    DB::table('migrations')->where('migration', $migrationName)->delete();
                } catch (\Throwable $e) {
                    Log::error('盒码应用迁移回滚失败', [
                        'app' => self::APP_ID,
                        'file' => basename($file),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * 清理历史遗留的孤儿配置记录（幂等）
     *
     * 旧版 Install 脚本曾用错误 code 格式（app_niuren.boxcode_*，含点号）写入配置组/配置项，
     * 与框架标准格式（app_niuren_boxcode_*，点转下划线）并存，产生孤儿记录。
     *
     * LIKE 模式特性：点号 `.` 为字面量、下划线 `_` 为单字符通配符。
     * 模式 `app_niuren.boxcode_%` 中第 11 位为字面点号，仅匹配含点号的孤儿记录，
     * 不会误伤框架写入的正确下划线记录（其第 11 位为下划线，与字面点号不匹配）。
     */
    protected function cleanupOrphanConfigs(): void
    {
        if (! class_exists(\App\Models\ConfigGroup::class) || ! class_exists(\App\Models\ConfigItem::class)) {
            return;
        }

        $orphanLike = 'app_niuren.boxcode_%';

        try {
            $orphanGroupIds = \App\Models\ConfigGroup::where('code', 'like', $orphanLike)->pluck('id');

            if ($orphanGroupIds->isNotEmpty()) {
                \App\Models\ConfigItem::whereIn('group_id', $orphanGroupIds)->delete();
                \App\Models\ConfigGroup::whereIn('id', $orphanGroupIds)->delete();
            }

            // 兜底：清理任何残留的点号 code 配置项
            \App\Models\ConfigItem::where('code', 'like', $orphanLike)->delete();
        } catch (\Throwable $e) {
            Log::error('盒码应用孤儿配置清理失败', [
                'app' => self::APP_ID,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
