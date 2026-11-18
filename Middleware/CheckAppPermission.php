<?php

namespace App\Apps\NiurenBoxcode\Middleware;

use App\Enums\Status;
use App\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;

/**
 * 盒码应用后台细粒度权限中间件。
 *
 * 框架内置的 can: 依赖 Gate，但本框架未注册任何 Gate（权限体系走
 * admin_permissions + AdminUser::hasPermission），can: 会对所有人（含超管）
 * 返回 403。故在应用内提供专用中间件，直接复用 AdminUser 权限校验 manifest
 * 声明的应用权限码，真正落实应用级 RBAC。
 *
 * 用法（路由中间件参数传入一个或多个权限码，满足任意一个即放行）：
 *   ->middleware('niuren.boxcode.permission:niuren.boxcode.software.manage')
 */
class CheckAppPermission
{
    public function handle(Request $request, Closure $next, string ...$permissionCodes)
    {
        $user = $request->user('admin');

        if (! $user) {
            return $this->deny($request, 40003, '登录已过期，请重新登录', 401);
        }

        // 账号被禁用后立即终止会话，防止禁用后仍可继续操作后台
        if ($user->status === Status::DISABLED) {
            auth('admin')->logout();

            return $this->deny($request, 40102, '账号已被禁用', 401);
        }

        // 超级管理员或未声明权限码时放行（后者仅需登录）
        if ($user->isSuperAdmin() || empty($permissionCodes)) {
            return $next($request);
        }

        $permissions = cache()->remember(
            "user:{$user->id}:permissions",
            config('cmspro.cache.permission_ttl', 3600),
            fn () => $user->getAllPermissions()
        );

        foreach ($permissionCodes as $code) {
            if (in_array($code, $permissions, true)) {
                return $next($request);
            }
        }

        return $this->deny($request, 40101, '无访问权限', 403);
    }

    /**
     * 统一拒绝响应：API 请求返回 JSON，页面请求抛出 HTTP 异常以渲染错误视图。
     */
    private function deny(Request $request, int $code, string $message, int $httpStatus)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(ApiResponse::error($code, $message), $httpStatus);
        }

        abort($httpStatus, $message);
    }
}
