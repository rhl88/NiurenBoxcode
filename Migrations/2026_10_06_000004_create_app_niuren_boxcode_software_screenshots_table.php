<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_software_screenshots')) {
            return;
        }

        Schema::create('app_niuren_boxcode_software_screenshots', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('所属软件ID');
            $table->string('image_url', 500)->comment('截图URL');
            $table->string('alt', 150)->default('')->comment('图片alt描述');
            $table->unsignedInteger('sort')->default(0)->comment('排序（升序）');
            $table->timestamp('create_time')->nullable()->comment('创建时间');

            $table->index('software_id', 'idx_bx_ss_sw_id');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_software_screenshots` COMMENT '盒码-软件截图表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_software_screenshots');
    }
};