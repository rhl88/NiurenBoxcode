<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_software_tags')) {
            return;
        }

        Schema::create('app_niuren_boxcode_software_tags', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('software_id')->comment('所属软件ID');
            $table->string('tag_name', 50)->comment('标签名称');
            $table->string('tag_slug', 80)->comment('标签标识');
            $table->timestamp('create_time')->nullable()->comment('创建时间');

            $table->index('software_id', 'idx_bx_st_sw_id');
            $table->index('tag_slug', 'idx_bx_st_tag_slug');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_software_tags` COMMENT '盒码-软件标签关联表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_software_tags');
    }
};