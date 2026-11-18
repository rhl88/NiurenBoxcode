<?php

/**
 * 盒码 · 全局辅助函数
 */

if (! function_exists('formatFileSize')) {
    /**
     * 格式化文件大小为可读字符串
     *
     * @param  int  $bytes  文件字节数
     * @return string       格式化后的大小，如 "2.5 MB"
     */
    function formatFileSize(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = (int) floor(log($bytes, 1024));
        $i = min($i, count($units) - 1);

        return round($bytes / (1024 ** $i), 1) . ' ' . $units[$i];
    }
}

if (! function_exists('boxcode_home_base')) {
    /**
     * 计算盒码前台基础地址
     *
     * 前台路由由 ServiceProvider::registerHomeRoutes() 按 access_mode 注册：
     * - path 模式（默认）：注册在 /{access_path} 前缀下，返回如 '/niuren/boxcode'
     * - domain 模式：注册在绑定子域名下，返回含协议的完整域名；未配置域名时回退 path 模式
     *
     * 读取口径与 registerHomeRoutes() 完全一致，均取 config('apps.niuren.boxcode.*')
     * （已由 ServiceProvider::applyDatabaseConfigs() 合并后台保存值），故无额外数据库查询。
     *
     * @return string 前台基础地址，不含末尾斜杠
     */
    function boxcode_home_base(): string
    {
        if ((string) config('apps.niuren.boxcode.access_mode', 'path') === 'domain') {
            $domains = array_filter(array_map(
                'trim',
                explode(',', (string) config('apps.niuren.boxcode.access_domain', ''))
            ));

            if ($domains !== []) {
                // 优先使用当前请求命中的域名，否则取配置的第一个
                $currentHost = request()->getHost();
                $domain = in_array($currentHost, $domains, true) ? $currentHost : (string) reset($domains);
                $scheme = request()->isSecure() ? 'https' : 'http';

                return $scheme . '://' . $domain;
            }
        }

        return '/' . trim((string) config('apps.niuren.boxcode.access_path', 'niuren/boxcode'), '/');
    }
}

if (! function_exists('boxcode_url')) {
    /**
     * 生成盒码前台 URL
     *
     * 视图中直接书写 '/software/xxx' 这类根路径链接，在 path 模式下会落到站点根路径
     * 而命中 404（框架对 HTML 请求的 404 仍返回 200 状态码，排查时极易误判）。
     * 所有前台页面链接必须经此函数生成，以自动适配 path / domain 两种访问模式。
     *
     * 注意：本函数负责前台与用户端页面路由（含 /user/favorites 等用户端路径），
     * 静态资源用 asset()，后台管理与 API 链接保持原样。
     *
     * @param  string  $path  前台相对路径，如 '/software/boxmark'；传空串返回前台首页地址
     * @return string         path 模式返回带前缀的绝对路径，domain 模式返回完整 URL
     */
    function boxcode_url(string $path = ''): string
    {
        $base = boxcode_home_base();
        $path = trim($path);

        return $path === '' ? $base : $base . '/' . ltrim($path, '/');
    }
}

if (! function_exists('boxcode_is_active')) {
    /**
     * 判断当前请求是否命中指定前台路径
     *
     * 视图原先写 request()->is('pc*')，但 path 模式下实际请求路径是 niuren/boxcode/pc，
     * 永远匹配不上，导航栏「当前平台」高亮全部失效。本函数先剥离访问前缀再比对，
     * path / domain 两种模式下行为一致。
     *
     * @param  string  $path   前台相对路径，如 '/pc'；首页传 '/'
     * @param  bool    $exact  true=仅路径完全相等才算命中；false（默认）=命中自身或其子路径
     * @return bool
     */
    function boxcode_is_active(string $path, bool $exact = false): bool
    {
        // 剥离访问前缀，得到与 home.php 路由定义同口径的相对路径
        $prefix = trim((string) parse_url(boxcode_home_base(), PHP_URL_PATH), '/');
        $current = trim(request()->path(), '/');

        if ($prefix !== '' && str_starts_with($current, $prefix)) {
            $current = trim(substr($current, strlen($prefix)), '/');
        }

        $target = trim($path, '/');

        if ($exact) {
            return $current === $target;
        }

        // 首页：剥离前缀后为空串
        if ($target === '') {
            return $current === '';
        }

        return $current === $target || str_starts_with($current, $target . '/');
    }
}