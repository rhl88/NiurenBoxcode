<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_security_scans')) {
            return;
        }

        Schema::create('app_niuren_boxcode_security_scans', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('软件ID');
            $table->unsignedBigInteger('version_id')->nullable()->comment('版本ID');
            $table->string('file_path', 500)->comment('扫描文件路径');
            $table->string('file_hash', 128)->nullable()->comment('文件SHA256哈希');
            $table->string('scan_engine', 30)->comment('扫描引擎：virustotal/clamonav/no_scanner');
            $table->string('scan_result', 20)->comment('扫描结果：clean/low_risk/high_risk/unknown');
            $table->unsignedInteger('positives')->default(0)->comment('报毒引擎数');
            $table->unsignedInteger('total_engines')->default(0)->comment('扫描引擎总数');
            $table->string('permalink', 500)->nullable()->comment('扫描报告链接（VirusTotal）');
            $table->string('message', 500)->nullable()->comment('扫描结果说明');
            $table->timestamp('create_time')->nullable()->comment('扫描时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('software_id', 'idx_bx_ss_software');
            $table->index('version_id', 'idx_bx_ss_version');
            $table->index('scan_result', 'idx_bx_ss_result');
            $table->index('create_time', 'idx_bx_ss_ctime');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_security_scans` COMMENT '盒码-安全扫描记录表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_security_scans');
    }
};