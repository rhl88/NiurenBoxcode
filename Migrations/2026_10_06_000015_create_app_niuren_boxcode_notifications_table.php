<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_notifications')) {
            return;
        }

        Schema::create('app_niuren_boxcode_notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->default(0)->comment('接收用户ID，0=全体公告');
            $table->unsignedTinyInteger('type')->comment('通知类型：1-审核结果 2-软件更新 3-系统公告 4-评论回复 5-举报处理 6-入驻审核 7-版本下架');
            $table->string('title', 200)->comment('通知标题');
            $table->text('content')->comment('通知内容');
            $table->string('related_type', 50)->nullable()->comment('关联类型：software/version/report/developer/comments等');
            $table->unsignedBigInteger('related_id')->default(0)->comment('关联业务ID');
            $table->unsignedTinyInteger('is_read')->default(0)->comment('是否已读：0-未读 1-已读');
            $table->timestamp('read_time')->nullable()->comment('阅读时间');
            $table->timestamp('create_time')->nullable()->comment('发送时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('user_id', 'idx_bx_ntf_user_id');
            $table->index('type', 'idx_bx_ntf_type');
            $table->index(['user_id', 'is_read'], 'idx_bx_ntf_uid_read');
            $table->index('create_time', 'idx_bx_ntf_ctime');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_notifications` COMMENT '盒码-站内信通知表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_notifications');
    }
};