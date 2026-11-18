<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_developer_applications')) {
            return;
        }

        Schema::create('app_niuren_boxcode_developer_applications', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->comment('申请人用户ID');
            $table->unsignedTinyInteger('type')->comment('申请类型：1-个人 2-企业');
            $table->string('identifier', 80)->comment('申请的开发者标识');
            $table->string('name', 100)->comment('开发者名称');
            $table->string('slogan', 200)->default('')->comment('个性签名');
            $table->text('introduction')->nullable()->comment('开发者简介');
            $table->string('website', 300)->default('')->comment('个人/企业网站');
            $table->string('email', 100)->default('')->comment('联系邮箱');
            $table->string('wechat', 100)->default('')->comment('微信号');
            $table->string('github', 100)->default('')->comment('GitHub主页');
            $table->string('enterprise_name', 150)->default('')->comment('企业名称');
            $table->string('enterprise_license', 500)->default('')->comment('营业执照图片');
            $table->string('real_name', 50)->default('')->comment('实名');
            $table->string('id_card', 50)->default('')->comment('身份证号（加密存储）');
            $table->text('expertise_areas')->nullable()->comment('擅长领域');
            $table->text('representative_works')->nullable()->comment('代表作品描述');
            $table->unsignedTinyInteger('review_status')->default(0)->comment('审核状态：0-待审 1-通过 2-驳回');
            $table->string('review_remark', 500)->default('')->comment('审核备注');
            $table->unsignedBigInteger('review_user_id')->default(0)->comment('审核人ID');
            $table->timestamp('review_time')->nullable()->comment('审核时间');
            $table->timestamp('create_time')->nullable()->comment('申请时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('user_id', 'idx_bx_da_user_id');
            $table->index('review_status', 'idx_bx_da_review_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_developer_applications` COMMENT '盒码-开发者入驻申请表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_developer_applications');
    }
};