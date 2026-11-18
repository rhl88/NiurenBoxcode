<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_reports')) {
            return;
        }

        Schema::create('app_niuren_boxcode_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->comment('举报人用户ID');
            $table->unsignedBigInteger('software_id')->comment('被举报软件ID');
            $table->unsignedTinyInteger('report_type')->comment('举报类型：1-侵权 2-恶意软件 3-虚假信息 4-违规内容');
            $table->string('title', 200)->comment('举报标题');
            $table->text('description')->comment('举报描述');
            $table->text('evidence')->nullable()->comment('证据材料（JSON）');
            $table->unsignedTinyInteger('handle_status')->default(0)->comment('处理状态：0-待处理 1-处理中 2-已处理 3-举报不成立');
            $table->unsignedTinyInteger('penalty_level')->default(0)->comment('处罚级别：0-未处罚 1-轻微 2-一般 3-严重 4-极严重');
            $table->text('handle_remark')->nullable()->comment('处理备注');
            $table->unsignedBigInteger('handle_user_id')->default(0)->comment('处理人ID');
            $table->timestamp('handle_time')->nullable()->comment('处理时间');
            $table->string('ip', 45)->nullable()->comment('举报人IP');
            $table->timestamp('create_time')->nullable()->comment('举报时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('user_id', 'idx_bx_rp_user_id');
            $table->index('software_id', 'idx_bx_rp_sw_id');
            $table->index('report_type', 'idx_bx_rp_type');
            $table->index('handle_status', 'idx_bx_rp_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_reports` COMMENT '盒码-举报表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_reports');
    }
};