<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_niuren_boxcode_developers')) {
            return;
        }

        Schema::create('app_niuren_boxcode_developers', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->comment('主键ID');
            $table->unsignedBigInteger('user_id')->comment('关联用户ID');
            $table->string('identifier', 80)->comment('开发者唯一标识（URL友好）');
            $table->string('name', 100)->comment('开发者名称');
            $table->unsignedTinyInteger('type')->default(1)->comment('开发者类型：1-个人 2-企业');
            $table->string('avatar', 500)->default('')->comment('头像');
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
            $table->unsignedInteger('software_count')->default(0)->comment('软件数量');
            $table->unsignedInteger('total_downloads')->default(0)->comment('总下载量');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-禁用 1-启用');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->unique('identifier', 'uq_bx_dev_identifier');
            $table->index('user_id', 'idx_bx_dev_user_id');
            $table->index('type', 'idx_bx_dev_type');
            $table->index('status', 'idx_bx_dev_status');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_niuren_boxcode_developers` COMMENT '盒码-开发者表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_niuren_boxcode_developers');
    }
};