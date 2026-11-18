<?php

namespace App\Apps\NiurenBoxcode;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    private const APP_PATH = 'app/Apps/NiurenBoxcode';
    private const APP_ID = 'niuren.boxcode';

    public function register(): void
    {
        // 合并应用配置
        $this->mergeConfigFrom(
            base_path(self::APP_PATH . '/Config/boxcode.php'),
            'apps.niuren.boxcode'
        );
    }

    /**
     * 应用启动
     *
     * 【为什么必须在此处兜底】
     * 框架 AppServiceProvider 在 booted 回调中调用 $app->register()，Laravel 因
     * isBooted() 为 true 会紧接着自动执行 bootProvider() 启动本方法。该调用点本身
     * 没有 try-catch，异常会一路逃逸到 Kernel::handle()，渲染成全站每个 URL 的
     * 500 错误页（含后台管理入口自身，无法登录去禁用本应用）。
     *
     * 框架已用 AppCircuitBreaker 在外层包住 register() 作为第二道防线，但两道防线的
     * 语义不同：
     *   - 本方法内捕获 → 应用部分降级（仅缺失出错的那部分功能），仍可继续提供服务；
     *   - 逃逸到框架层 → 应用被整体熔断禁用，冷却期内所有路由返回 503。
     * 因此优先在此处兜底，把故障范围压到最小，避免动辄让整个应用停摆。
     */
    public function boot(): void
    {
        try {
            $this->applyDatabaseConfigs();
            $this->registerMiddleware();
            $this->registerRoutes();
            $this->loadViews();
            $this->loadHelpers();
            $this->registerCommands();
        } catch (\Throwable $e) {
            $this->reportBootFailure($e);
        }
    }

    /**
     * 记录启动失败，且绝不向上抛出
     *
     * 主通道走 report()，落入 Laravel 日志（storage/logs/）；
     * 若日志系统自身不可用（如 DB/磁盘故障），降级到 error_log()，
     * 写入 PHP 错误日志，确保故障不会静默无痕迹。
     */
    private function reportBootFailure(\Throwable $e): void
    {
        try {
            report($e);
        } catch (\Throwable) {
            error_log(sprintf(
                '[%s] ServiceProvider::boot() 失败: %s in %s:%d',
                self::APP_ID,
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));
        }
    }

    /**
     * 注册应用 Artisan 命令
     *
     * manifest.json 不支持 commands 字段，应用级命令只能在 ServiceProvider 内注册。
     * 仅控制台环境注册，并用 class_exists 过滤，避免命令类缺失时阻断 Web 启动。
     */
    protected function registerCommands(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $available = array_values(array_filter([
            Console\SeedCommand::class,
        ], 'class_exists'));

        if ($available !== []) {
            $this->commands($available);
        }
    }

    /**
     * 注册应用级中间件别名。
     *
     * - niuren.boxcode.permission：框架未绑定 Gate，内置 can: 中间件会对所有人返回 403，
     *   故提供应用专用中间件校验 manifest 声明的权限码（复用 AdminUser::hasPermission）。
     * - niuren.boxcode.user.auth：用户端页面已迁出框架 /user 路径体系，框架全局异常处理
     *   只识别 user/boxcode 开头的路径跳前台登录页，故需应用级中间件主动重定向。
     */
    protected function registerMiddleware(): void
    {
        $this->app['router']->aliasMiddleware(
            'niuren.boxcode.permission',
            Middleware\CheckAppPermission::class
        );

        $this->app['router']->aliasMiddleware(
            'niuren.boxcode.user.auth',
            Middleware\EnsureUserAuthenticated::class
        );
    }

    /**
     * 将数据库配置（config_items）合并进运行时 config，使全站 config('apps.niuren.boxcode.*')
     * 读取到后台「系统配置」保存的值（数据库优先、静态默认兜底）。
     *
     * 框架无 DB→config 自动覆盖机制，故在应用 boot 阶段一次性合并：
     * - 仅合并静态配置文件中已存在的键（精确 code 匹配，规避 LIKE 通配符误伤）；
     * - 按静态默认值类型回转（bool/int/float/string），避免开关型 "0" 字符串被误判为真；
     * - 数据库无记录或值为空时保留静态默认值；
     * - 任何异常静默回退静态默认，不阻断应用启动。
     *
     * code 格式与框架一致：app_{应用id点转下划线}_{配置名}，如 app_niuren_boxcode_site_name。
     */
    protected function applyDatabaseConfigs(): void
    {
        try {
            $defaults = config('apps.niuren.boxcode');
            if (! is_array($defaults) || $defaults === []) {
                return;
            }

            $prefix = 'app_' . str_replace('.', '_', self::APP_ID) . '_';

            // 构建 code => 配置键 的精确映射（仅静态配置已有的键）
            $codeToKey = [];
            foreach (array_keys($defaults) as $key) {
                $codeToKey[$prefix . $key] = $key;
            }

            $rows = \App\Models\ConfigItem::whereIn('code', array_keys($codeToKey))
                ->pluck('value', 'code');

            foreach ($rows as $code => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                $key = $codeToKey[$code];
                $default = $defaults[$key];

                // 按静态默认值类型回转，保持与配置文件一致的类型语义
                if (is_bool($default)) {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                } elseif (is_int($default)) {
                    $value = (int) $value;
                } elseif (is_float($default)) {
                    $value = (float) $value;
                } else {
                    $value = (string) $value;
                }

                config(['apps.niuren.boxcode.' . $key => $value]);
            }
        } catch (\Throwable $e) {
            // 静默回退静态默认值，不阻断启动
        }
    }

    /**
     * 加载应用辅助函数
     */
    protected function loadHelpers(): void
    {
        require_once base_path(self::APP_PATH . '/Helpers/functions.php');
    }

    /**
     * 注册路由：后台管理端、前台（按访问模式动态）、用户端
     *
     * 后台管理端与用户端 API 路由前缀固定，不受访问模式影响；
     * 前台页面、公开 API 由 registerHomeRoutes()，用户端页面由 registerUserRoutes()，
     * 均按 access_mode 配置动态注册。
     */
    protected function registerRoutes(): void
    {
        // 后台管理端页面路由
        Route::prefix('admin/niuren/boxcode')
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Admin')
            ->middleware(['web', 'auth:admin', 'permission:admin'])
            ->name('niuren.boxcode.admin.')
            ->group(base_path(self::APP_PATH . '/Routes/admin.php'));

        // 后台管理端 API 路由
        Route::prefix('api/admin/niuren/boxcode/v1')
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Admin')
            ->middleware(['web', 'auth:admin', 'permission:admin'])
            ->name('niuren.boxcode.admin.api.')
            ->group(base_path(self::APP_PATH . '/Routes/admin-api.php'));

        // 前台路由（页面 + 公开 API），按访问模式动态注册
        $this->registerHomeRoutes();

        // 用户端页面路由（需登录），按访问模式动态注册
        $this->registerUserRoutes();

        // 用户端 API 路由（需登录）
        Route::prefix('api/user/niuren/boxcode/v1')
            ->namespace('App\Apps\NiurenBoxcode\Controllers\User')
            ->middleware(['web', 'auth:web', 'front_user_status'])
            ->name('niuren.boxcode.user.api.')
            ->group(base_path(self::APP_PATH . '/Routes/user-api.php'));
    }

    /**
     * 注册前台路由（页面 + 公开 API），根据访问模式动态选择前缀/域名
     *
     * 访问模式（access_mode，存于 config_items，回退 manifest 默认 path）：
     * - path（默认）：注册在 /{access_path} 前缀下，不占用站点根路径
     * - domain：注册在绑定子域名下，未配置域名时不注册前台路由
     *
     * 前台公开 API 前缀固定为 api/niuren/boxcode/v1，不随访问模式变化；
     * domain 模式下 API 同样注册在子域名内。
     */
    protected function registerHomeRoutes(): void
    {
        $accessMode = $this->getConfigValue('access_mode', 'path');

        if ($accessMode === 'domain') {
            $domains = array_filter(array_map('trim', explode(',', $this->getConfigValue('access_domain', ''))));
            foreach ($domains as $domain) {
                Route::domain($domain)
                    ->middleware(['web'])
                    ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
                    ->name('niuren.boxcode.home.')
                    ->group(base_path(self::APP_PATH . '/Routes/home.php'));

                Route::domain($domain)
                    ->prefix('api/niuren/boxcode/v1')
                    ->middleware(['web', 'throttle:60,1'])
                    ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
                    ->name('niuren.boxcode.home.api.')
                    ->group(base_path(self::APP_PATH . '/Routes/home-api.php'));
            }

            return;
        }

        // path 模式：注册在 access_path 前缀下（去除首尾斜杠），盒码不占用站点根路径
        $prefix = trim($this->getConfigValue('access_path', 'niuren/boxcode'), '/');

        Route::prefix($prefix)
            ->middleware(['web'])
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
            ->name('niuren.boxcode.home.')
            ->group(base_path(self::APP_PATH . '/Routes/home.php'));

        Route::prefix('api/niuren/boxcode/v1')
            ->middleware(['web', 'throttle:60,1'])
            ->namespace('App\Apps\NiurenBoxcode\Controllers\Home')
            ->name('niuren.boxcode.home.api.')
            ->group(base_path(self::APP_PATH . '/Routes/home-api.php'));
    }

    /**
     * 注册用户端页面路由（需登录），与前台共用 access_mode 配置
     *
     * 用户端页面已迁出框架 /user 路径体系，归属盒码前台：
     * - path 模式：注册在 /{access_path}/user 前缀下，如 /niuren/boxcode/user/favorites
     * - domain 模式：注册在绑定子域名下的 /user 前缀
     *
     * 认证使用应用级中间件 niuren.boxcode.user.auth（未登录跳框架前台登录页 /user/login，
     * 规避全局异常处理对非 user/boxcode 开头路径误跳后台登录页），front_user_status
     * 负责禁用账号的会话终止。
     */
    protected function registerUserRoutes(): void
    {
        $accessMode = $this->getConfigValue('access_mode', 'path');

        if ($accessMode === 'domain') {
            $domains = array_filter(array_map('trim', explode(',', $this->getConfigValue('access_domain', ''))));
            foreach ($domains as $domain) {
                Route::domain($domain)
                    ->prefix('user')
                    ->middleware(['web', 'niuren.boxcode.user.auth', 'front_user_status'])
                    ->namespace('App\Apps\NiurenBoxcode\Controllers\User')
                    ->name('niuren.boxcode.user.')
                    ->group(base_path(self::APP_PATH . '/Routes/user.php'));
            }

            return;
        }

        // path 模式：注册在 access_path/user 前缀下（去除首尾斜杠）
        $prefix = trim($this->getConfigValue('access_path', 'niuren/boxcode'), '/');

        Route::prefix($prefix . '/user')
            ->middleware(['web', 'niuren.boxcode.user.auth', 'front_user_status'])
            ->namespace('App\Apps\NiurenBoxcode\Controllers\User')
            ->name('niuren.boxcode.user.')
            ->group(base_path(self::APP_PATH . '/Routes/user.php'));
    }

    /**
     * 注册视图命名空间
     */
    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path(self::APP_PATH . '/Views'),
            'niuren.boxcode'
        );
    }

    /**
     * 从数据库读取应用配置值（config_items 表），未保存或为空时回退默认值
     *
     * code 格式与框架一致：app_{应用id点转下划线}_{配置名}，如 app_niuren_boxcode_access_mode。
     * 读取口径与 AppRouteConflictDetector 保持一致（不做 status 过滤）。
     */
    protected function getConfigValue(string $name, string $default = ''): string
    {
        try {
            $code = 'app_' . str_replace('.', '_', self::APP_ID) . '_' . $name;
            $value = \App\Models\ConfigItem::where('code', $code)->value('value');

            return ($value !== null && $value !== '') ? (string) $value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
