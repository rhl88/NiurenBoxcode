<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_download_logs')) {
            return;
        }

        Schema::create('app_niuren_boxcode_download_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('软件ID');
            $table->unsignedBigInteger('version_id')->default(0)->comment('版本ID');
            $table->unsignedBigInteger('user_id')->default(0)->comment('下载用户ID（0为未登录）');
            $table->unsignedTinyInteger('download_type')->default(1)->comment('下载类型：1-成品 2-源码');
            $table->string('ip', 45)->nullable()->comment('下载者IP');
            $table->string('user_agent', 500)->nullable()->comment('下载者UserAgent');
            $table->timestamp('create_time')->nullable()->comment('下载时间');

            $table->index('software_id', 'idx_bx_dl_sw_id');
            $table->index('user_id', 'idx_bx_dl_user_id');
            $table->index('create_time', 'idx_bx_dl_time');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_download_logs` COMMENT '盒码-下载日志表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_download_logs');
    }
};