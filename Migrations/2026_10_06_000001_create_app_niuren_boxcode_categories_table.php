<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_categories')) {
            return;
        }

        Schema::create('app_niuren_boxcode_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('parent_id')->default(0)->comment('父级ID，0为一级分类');
            $table->string('name', 50)->comment('分类名称');
            $table->string('slug', 100)->comment('分类标识（URL友好）');
            $table->string('platform', 20)->comment('所属平台：pc/mobile/web/other');
            $table->string('icon', 200)->default('')->comment('分类图标');
            $table->string('description', 200)->default('')->comment('分类描述');
            $table->unsignedInteger('sort')->default(0)->comment('排序（升序）');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('parent_id', 'idx_bx_cat_parent_id');
            $table->index('platform', 'idx_bx_cat_platform');
            $table->index('slug', 'idx_bx_cat_slug');
            $table->index('sort', 'idx_bx_cat_sort');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_categories` COMMENT '盒码-软件分类表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_categories');
    }
};