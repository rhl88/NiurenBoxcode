<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_report_appeals')) {
            return;
        }

        Schema::create('app_niuren_boxcode_report_appeals', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('report_id')->comment('关联举报ID');
            $table->unsignedBigInteger('user_id')->comment('申诉人用户ID');
            $table->string('title', 200)->comment('申诉标题');
            $table->text('description')->comment('申诉描述');
            $table->text('evidence')->nullable()->comment('证据材料（JSON）');
            $table->unsignedTinyInteger('review_status')->default(0)->comment('审核状态：0-待审 1-通过 2-驳回');
            $table->text('review_remark')->nullable()->comment('审核备注');
            $table->unsignedBigInteger('review_user_id')->default(0)->comment('审核人ID（须不同于原处理人）');
            $table->timestamp('review_time')->nullable()->comment('审核时间');
            $table->timestamp('create_time')->nullable()->comment('申诉时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('report_id', 'idx_bx_ra_report_id');
            $table->index('user_id', 'idx_bx_ra_user_id');
            $table->index('review_status', 'idx_bx_ra_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_report_appeals` COMMENT '盒码-申诉表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_report_appeals');
    }
};