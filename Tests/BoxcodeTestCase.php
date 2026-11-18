<?php

namespace App\Apps\NiurenBoxcode\Tests;

use App\Apps\NiurenBoxcode\Middleware\CheckAppPermission;
use App\Models\AdminRole;
use App\Models\AdminUser;
use Database\Seeders\AdminRoleSeeder;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * 盒码应用测试基类。
 *
 * 测试环境（sqlite :memory:）中应用由 apps 表动态加载，数据库无记录时应用不注册，
 * 因此本基类手动完成运行所需的全部引导，与 ServiceProvider::boot() 行为保持一致：
 * 1. 执行本应用的迁移文件（建表）；
 * 2. 加载 helpers，保证 boxcode_* 辅助函数可用；
 * 3. 注册应用级权限中间件别名 niuren.boxcode.permission；
 * 4. 注册后台页面 / 后台 API / 前台公开 API / 前台页面四组路由；
 * 5. 注册视图命名空间 niuren.boxcode。
 *
 * 另提供两类登录态工厂：超级管理员、无应用权限的普通管理员（用于验证权限拦截）。
 */
abstract class BoxcodeTestCase extends TestCase
{
    use RefreshDatabase;

    private const APP_PATH = 'app/Apps/NiurenBoxcode';

    protected function setUp(): void
    {
        parent::setUp();

        require_once base_path(self::APP_PATH . '/Helpers/functions.php');

        $this->registerMiddlewareAlias();
        $this->registerRoutes();
        $this->registerViews();
    }

    /**
     * RefreshDatabase 钩子：默认迁移完成后执行本应用迁移
     */
    protected function afterRefreshingDatabase(): void
    {
        $this->artisan('migrate', ['--path' => self::APP_PATH . '/Migrations']);

        $this->app[Kernel::class]->setArtisan(null);
    }

    /**
     * 注册应用级权限中间件别名（与 ServiceProvider::registerMiddleware() 一致）
     */
    protected function registerMiddlewareAlias(): void
    {
        $this->app['router']->aliasMiddleware(
            'niuren.boxcode.permission',
            CheckAppPermission::class
        );
    }

    /**
     * 手动挂载应用路由（与 ServiceProvider::registerRoutes() 一致）。
     *
     * 前台公开 API 去掉 throttle 中间件，避免测试连续请求触发限流干扰断言。
     */
    protected function registerRoutes(): void
    {
        Route::prefix('admin/niuren/boxcode')
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Admin')
            ->middleware(['web', 'auth:admin', 'permission:admin'])
            ->name('niuren.boxcode.admin.')
            ->group(base_path(self::APP_PATH . '/Routes/admin.php'));

        Route::prefix('api/admin/niuren/boxcode/v1')
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Admin')
            ->middleware(['web', 'auth:admin', 'permission:admin'])
            ->name('niuren.boxcode.admin.api.')
            ->group(base_path(self::APP_PATH . '/Routes/admin-api.php'));

        Route::prefix('api/niuren/boxcode/v1')
            ->middleware(['web'])
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
            ->name('niuren.boxcode.home.api.')
            ->group(base_path(self::APP_PATH . '/Routes/home-api.php'));

        Route::middleware(['web'])
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
            ->name('niuren.boxcode.home.')
            ->group(base_path(self::APP_PATH . '/Routes/home.php'));
    }

    /**
     * 注册视图命名空间（与 ServiceProvider::loadViews() 一致）
     */
    protected function registerViews(): void
    {
        view()->addNamespace('niuren.boxcode', base_path(self::APP_PATH . '/Views'));
    }

    /**
     * 以超级管理员身份登录（seed 框架角色与管理员账号）
     */
    protected function actingAsSuperAdmin(): AdminUser
    {
        $this->seed(AdminRoleSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admin = AdminUser::query()->where('username', 'admin')->firstOrFail();
        $this->actingAs($admin, 'admin');

        return $admin;
    }

    /**
     * 以「不含任何盒码权限」的普通管理员身份登录，用于验证权限中间件拦截。
     */
    protected function actingAsPlainAdmin(): AdminUser
    {
        $role = AdminRole::query()->create([
            'name' => '盒码无关管理员',
            'code' => 'boxcode_plain',
            'description' => '不含任何盒码应用权限',
            'parent_id' => null,
            'sort' => 99,
            'status' => 1,
        ]);

        $user = AdminUser::query()->create([
            'username' => 'plain_admin',
            'password' => Hash::make('plain123456'),
            'name' => '普通管理员',
            'status' => 1,
        ]);
        $user->roles()->attach($role->id);

        $this->actingAs($user, 'admin');

        return $user;
    }
}
