<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_friend_links')) {
            return;
        }

        Schema::create('app_niuren_boxcode_friend_links', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->string('name', 100)->comment('链接名称');
            $table->string('url', 300)->comment('链接地址');
            $table->string('logo', 500)->default('')->comment('Logo图片');
            $table->string('description', 200)->default('')->comment('描述');
            $table->unsignedInteger('sort')->default(0)->comment('排序（升序）');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('sort', 'idx_bx_fl_sort');
            $table->index('status', 'idx_bx_fl_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_friend_links` COMMENT '盒码-友链表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_friend_links');
    }
};