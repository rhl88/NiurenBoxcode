<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_comments')) {
            return;
        }

        Schema::create('app_niuren_boxcode_comments', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('软件ID');
            $table->unsignedBigInteger('user_id')->comment('用户ID');
            $table->unsignedBigInteger('parent_id')->default(0)->comment('父评论ID（0为顶级评论）');
            $table->unsignedBigInteger('reply_to_user_id')->default(0)->comment('回复目标用户ID');
            $table->text('content')->comment('评论内容');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-隐藏 1-显示');
            $table->string('ip', 45)->nullable()->comment('评论者IP');
            $table->timestamp('create_time')->nullable()->comment('评论时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('software_id', 'idx_bx_cm_sw_id');
            $table->index('user_id', 'idx_bx_cm_user_id');
            $table->index('parent_id', 'idx_bx_cm_parent_id');
            $table->index('status', 'idx_bx_cm_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_comments` COMMENT '盒码-评论表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_comments');
    }
};