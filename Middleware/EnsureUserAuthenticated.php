<?php

namespace App\Apps\NiurenBoxcode\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * 盒码用户端页面认证中间件。
 *
 * 盒码用户端页面已迁出框架 /user 路径体系，注册在应用自己的前台前缀下
 * （path 模式为 /niuren/boxcode/user/*，domain 模式为绑定域名下的 /user/*）。
 * 框架全局异常处理 bootstrap/app.php 中的 AuthenticationException 渲染逻辑
 * 只识别以 user 或 boxcode 开头的路径会跳前台登录页 /user/login，
 * 其余路径一律跳转后台登录页 admin.login。若沿用 auth:web，未登录访问
 * /niuren/boxcode/user/favorites 将被误跳到后台登录页。
 *
 * 故本中间件在 auth:web 之前完成登录态判断，未登录时主动重定向到前台登录页，
 * 不触发全局 AuthenticationException。重定向使用 guest()，原始地址会记入
 * session，框架登录成功后经 redirect()->intended() 自动回跳盒码用户端页面。
 *
 * 仅用于页面路由；API 路由（api/user/niuren/boxcode/v1）仍使用 auth:web，
 * 保证未登录返回 401 JSON。
 */
class EnsureUserAuthenticated
{
    /**
     * 处理请求：已登录放行，未登录重定向到前台登录页。
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        return redirect()->guest(route('user.login'));
    }
}
