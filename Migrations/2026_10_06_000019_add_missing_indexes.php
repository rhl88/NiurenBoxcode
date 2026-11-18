<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 待补齐的索引清单：表名 => [索引名 => 列（字符串或数组）]
     *
     * 均对应代码中真实存在的 WHERE / ORDER BY 查询模式：
     * - software.sort              首页精选、分类列表 orderByDesc('sort')
     * - software.platform_category_id 分类页 where category_id OR platform_category_id
     * - categories.status          Category::enabled() 作用域 where status=1
     * - security_scans.file_hash   版本入库时按哈希去重查询
     * - download_logs(software_id, create_time) 下载限流范围查询
     * - developer_applications.review_time 用户中心按审核时间倒序取最新申请
     */
    private array $indexes = [
        'app_niuren_boxcode_software' => [
            'idx_bx_sw_sort' => 'sort',
            'idx_bx_sw_plat_cat' => 'platform_category_id',
        ],
        'app_niuren_boxcode_categories' => [
            'idx_bx_cat_status' => 'status',
        ],
        'app_niuren_boxcode_security_scans' => [
            'idx_bx_ss_hash' => 'file_hash',
        ],
        'app_niuren_boxcode_download_logs' => [
            'idx_bx_dl_sw_time' => ['software_id', 'create_time'],
        ],
        'app_niuren_boxcode_developer_applications' => [
            'idx_bx_da_review_time' => 'review_time',
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $definitions) {
            foreach ($definitions as $name => $columns) {
                $this->addIndex($table, $columns, $name);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $definitions) {
            foreach (array_keys($definitions) as $name) {
                $this->dropIndex($table, $name);
            }
        }
    }

    /**
     * 幂等添加索引（表不存在或索引已存在时跳过）
     */
    private function addIndex(string $table, string|array $columns, string $name): void
    {
        if (! Schema::hasTable($table) || $this->indexExists($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $name) {
            $blueprint->index($columns, $name);
        });
    }

    /**
     * 幂等删除索引（表或索引不存在时跳过）
     */
    private function dropIndex(string $table, string $name): void
    {
        if (! Schema::hasTable($table) || ! $this->indexExists($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($name) {
            $blueprint->dropIndex($name);
        });
    }

    /**
     * 跨驱动检测索引是否已存在
     */
    private function indexExists(string $table, string $name): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        if ($driver === 'mysql') {
            $row = $connection->selectOne(
                'SELECT COUNT(1) AS cnt FROM information_schema.statistics
                 WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                [$table, $name]
            );

            return (int) ($row->cnt ?? 0) > 0;
        }

        if ($driver === 'sqlite') {
            $row = $connection->selectOne(
                "SELECT COUNT(1) AS cnt FROM sqlite_master WHERE type = 'index' AND name = ?",
                [$name]
            );

            return (int) ($row->cnt ?? 0) > 0;
        }

        // 其他驱动无统一元数据查询方式，保守返回 false（生产环境为 MySQL）
        return false;
    }
};
