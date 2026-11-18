<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_notification_prefs')) {
            return;
        }

        Schema::create('app_niuren_boxcode_notification_prefs', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->unique('uk_bx_np_user_id')->comment('用户ID');
            $table->json('prefs')->comment('通知类型开关 JSON，格式：{"1":true,"2":false,...}');
            $table->unsignedTinyInteger('email_notify')->default(0)->comment('是否开启邮件通知：0-关闭 1-开启');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_notification_prefs` COMMENT '盒码-通知偏好设置表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_notification_prefs');
    }
};