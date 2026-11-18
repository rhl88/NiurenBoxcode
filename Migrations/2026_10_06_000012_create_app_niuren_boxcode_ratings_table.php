<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_ratings')) {
            return;
        }

        Schema::create('app_niuren_boxcode_ratings', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->comment('用户ID');
            $table->unsignedBigInteger('software_id')->comment('软件ID');
            $table->unsignedTinyInteger('score')->comment('评分（1-5）');
            $table->timestamp('create_time')->nullable()->comment('评分时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->unique(['user_id', 'software_id'], 'uq_bx_rt_user_sw');
            $table->index('software_id', 'idx_bx_rt_sw_id');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_ratings` COMMENT '盒码-评分表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_ratings');
    }
};