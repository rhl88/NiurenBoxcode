<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_software_versions')) {
            return;
        }

        Schema::create('app_niuren_boxcode_software_versions', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('所属软件ID');
            $table->string('version_no', 30)->comment('版本号（语义化版本）');
            $table->string('file_path', 500)->comment('成品文件路径');
            $table->string('file_name', 200)->comment('文件名');
            $table->unsignedBigInteger('file_size')->default(0)->comment('文件大小（字节）');
            $table->string('file_hash', 128)->default('')->comment('文件哈希（SHA256）');
            $table->string('source_file_path', 500)->default('')->comment('源码文件路径');
            $table->string('source_file_name', 200)->default('')->comment('源码文件名');
            $table->unsignedBigInteger('source_file_size')->default(0)->comment('源码文件大小（字节）');
            $table->string('source_file_hash', 128)->default('')->comment('源码文件哈希（SHA256）');
            $table->text('changelog')->nullable()->comment('更新日志（Markdown格式）');
            $table->unsignedTinyInteger('audit_status')->default(0)->comment('审核状态：0-待审 1-通过 2-驳回 3-已下架');
            $table->string('audit_remark', 500)->default('')->comment('审核备注');
            $table->unsignedBigInteger('audit_user_id')->default(0)->comment('审核人ID');
            $table->timestamp('audit_time')->nullable()->comment('审核时间');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->unsignedInteger('download_count')->default(0)->comment('该版本下载量');
            $table->unsignedTinyInteger('is_current')->default(0)->comment('是否当前版本：0-否 1-是');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('software_id', 'idx_bx_ver_sw_id');
            $table->index('audit_status', 'idx_bx_ver_audit_status');
            $table->index('is_current', 'idx_bx_ver_current');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_software_versions` COMMENT '盒码-软件版本表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_software_versions');
    }
};