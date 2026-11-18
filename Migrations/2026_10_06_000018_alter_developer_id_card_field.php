<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 扩展 id_card 字段以容纳加密内容（50 → 500）
        $this->alterIdCardLength('app_niuren_boxcode_developer_applications', 500);
        $this->alterIdCardLength('app_niuren_boxcode_developers', 500);
    }

    public function down(): void
    {
        // 回滚为原始长度
        $this->alterIdCardLength('app_niuren_boxcode_developer_applications', 50);
        $this->alterIdCardLength('app_niuren_boxcode_developers', 50);
    }

    /**
     * 修改 id_card 字段长度（幂等 + 跨驱动安全）
     *
     * MySQL 使用原生 ALTER 语句（避免 Blueprint::change() 的跨驱动兼容问题）；
     * SQLite 等不支持列修改的驱动直接跳过（测试环境建表时已按迁移链定义，不受影响）。
     */
    private function alterIdCardLength(string $table, int $length): void
    {
        // 幂等守卫：表或字段不存在时跳过（如应用已卸载）
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id_card')) {
            return;
        }

        $connection = Schema::getConnection();
        if ($connection->getDriverName() !== 'mysql') {
            return;
        }

        $connection->statement(
            "ALTER TABLE `{$table}` MODIFY `id_card` VARCHAR({$length}) NOT NULL DEFAULT '' COMMENT '身份证号（加密存储）'"
        );
    }
};
