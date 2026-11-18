<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_software')) {
            return;
        }

        Schema::create('app_niuren_boxcode_software', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->string('name', 150)->comment('软件名称');
            $table->string('slug', 200)->comment('软件标识（URL友好，唯一）');
            $table->unsignedBigInteger('category_id')->comment('所属二级分类ID');
            $table->unsignedBigInteger('platform_category_id')->default(0)->comment('所属一级平台分类ID');
            $table->string('platform', 20)->comment('所属平台：pc/mobile/web/other');
            $table->string('icon', 500)->comment('软件图标');
            $table->string('summary', 300)->comment('软件简介');
            $table->longText('description')->comment('软件详细介绍');
            $table->unsignedTinyInteger('has_source_code')->default(0)->comment('是否含源码：0-无 1-有');
            $table->string('open_source_license', 50)->default('')->comment('开源协议');
            $table->string('dev_environment', 300)->default('')->comment('开发环境要求');
            $table->text('compile_guide')->nullable()->comment('编译/部署教程');
            $table->text('source_usage_guide')->nullable()->comment('源码使用说明');
            $table->text('disclaimer')->nullable()->comment('免责声明');
            $table->string('website', 300)->default('')->comment('软件主页');
            $table->string('demo_url', 300)->default('')->comment('演示地址');
            $table->string('video_url', 300)->default('')->comment('视频介绍地址');
            $table->string('supported_languages', 100)->default('')->comment('支持语言');
            $table->string('dev_language', 50)->default('')->comment('开发语言');
            $table->unsignedInteger('download_count')->default(0)->comment('成品下载量');
            $table->unsignedInteger('source_download_count')->default(0)->comment('源码下载量');
            $table->unsignedInteger('favorite_count')->default(0)->comment('收藏量');
            $table->unsignedInteger('comment_count')->default(0)->comment('评论数');
            $table->decimal('rating_avg', 2, 1)->default(0.0)->comment('平均评分');
            $table->unsignedInteger('rating_count')->default(0)->comment('评分人数');
            $table->unsignedInteger('view_count')->default(0)->comment('浏览数');
            $table->unsignedBigInteger('developer_id')->default(0)->comment('开发者ID（0为平台收录）');
            $table->unsignedTinyInteger('audit_status')->default(0)->comment('审核状态：0-待审 1-通过 2-驳回 3-已下架');
            $table->string('audit_remark', 500)->default('')->comment('审核备注');
            $table->unsignedBigInteger('audit_user_id')->default(0)->comment('审核人ID');
            $table->timestamp('audit_time')->nullable()->comment('审核时间');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->unsignedTinyInteger('is_featured')->default(0)->comment('是否推荐：0-否 1-是');
            $table->unsignedInteger('sort')->default(0)->comment('排序（升序）');
            $table->string('seo_title', 150)->default('')->comment('SEO标题');
            $table->string('seo_keywords', 300)->default('')->comment('SEO关键词');
            $table->string('seo_description', 500)->default('')->comment('SEO描述');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->unique('slug', 'uq_bx_sw_slug');
            $table->index('category_id', 'idx_bx_sw_category_id');
            $table->index('platform', 'idx_bx_sw_platform');
            $table->index('audit_status', 'idx_bx_sw_audit_status');
            $table->index('developer_id', 'idx_bx_sw_developer_id');
            $table->index('status', 'idx_bx_sw_status');
            $table->index('is_featured', 'idx_bx_sw_featured');
            $table->index('download_count', 'idx_bx_sw_download');
            $table->index('rating_avg', 'idx_bx_sw_rating');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_software` COMMENT '盒码-软件表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_software');
    }
};