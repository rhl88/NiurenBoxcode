<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>#{{ $tag }} 标签 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="标签 #{{ $tag }} 下的精选软件合集">
    <meta name="keywords" content="{{ $tag }},软件下载,软件标签,{{ config('apps.niuren.boxcode.site_name', '盒码') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/tag/' . urlencode($tag))) }}">
    {{-- JSON-LD BreadcrumbList --}}
    @php
        // 未注册 /tags 聚合路由，面包屑只保留「首页 / #标签名」两级，避免出现死链
        $breadcrumbItems = [
            ['name' => config('apps.niuren.boxcode.site_name', '盒码'), 'url' => url(boxcode_url())],
            ['name' => '#' . $tag, 'url' => url(boxcode_url('/tag/' . urlencode($tag)))]
        ];
    @endphp
    @include('niuren.boxcode::Home.partials.json-ld-breadcrumb', ['breadcrumbItems' => $breadcrumbItems])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        /* ========== Design Token ========== */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-deep: #1e40af;
            --primary-light: #dbeafe;
            --primary-lighter: #eff6ff;
            --primary-rgb: 37, 99, 235;
            --accent: #f97316;
            --success: #16a34a;
            --success-light: #dcfce7;
            --danger: #dc2626;
            --danger-light: #fee2e2;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --text: #0f172a;
            --text-secondary: #475569;
            --text-third: #64748b;
            --text-light: #94a3b8;
            --bg: #ffffff;
            --bg-gray: #f8fafc;
            --bg-muted: #f1f5f9;
            --bg-dark: #0b1220;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --shadow: 0 1px 2px rgba(15,23,42,.04), 0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06), 0 6px 16px rgba(15,23,42,.08);
            --shadow-lg: 0 8px 20px rgba(15,23,42,.08), 0 20px 40px rgba(15,23,42,.08);
            --shadow-brand: 0 6px 18px rgba(37,99,235,.22);
            --radius: 10px;
            --radius-lg: 16px;
            --radius-full: 999px;
            --ease: cubic-bezier(.25,.46,.45,.94);
            --ease-out: cubic-bezier(.16,1,.3,1);
            --dur: .28s;
            --max-width: 1200px;
            --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95); --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1); --purple: #7c3aed; --purple-light: #ede9fe; --purple-rgb: 124,58,237; --purple-dark: #6366f1;
        }

        /* ========== 基础重置 ========== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: "PingFang SC", "Microsoft YaHei", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: var(--text);
            background: var(--bg-gray);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        ul, ol { list-style: none; }
        button { cursor: pointer; font-family: inherit; }
        .container { max-width: var(--max-width); margin: 0 auto; padding: 0 20px; }

        /* ========== 头部导航 ========== */
        .header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            height: var(--header-height);
            background: var(--bg-alpha);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
        }
        .header-inner {
            display: flex; align-items: center; justify-content: space-between;
            max-width: var(--max-width); width: 100%;
            margin: 0 auto; padding: 0 20px;
        }
        .header-logo {
            display: flex; align-items: center; gap: 10px;
            font-size: 20px; font-weight: 700; color: var(--primary);
        }
        .header-logo i { font-size: 26px; }
        .header-nav { display: flex; align-items: center; gap: 32px; }
        .header-nav a {
            font-size: 14px; color: var(--text-secondary); transition: color var(--dur); font-weight: 500;
        }
        .header-nav a:hover, .header-nav a.active { color: var(--primary); }
        .header-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg-muted); border-radius: var(--radius-full);
            padding: 8px 16px; transition: box-shadow var(--dur);
        }
        .header-search:focus-within { box-shadow: 0 0 0 3px rgba(var(--primary-rgb),.15); }
        .header-search input {
            border: none; outline: none; background: transparent;
            font-size: 14px; color: var(--text); width: 180px;
        }
        .header-search input::placeholder { color: var(--text-light); }
        .header-search button {
            border: none; background: var(--primary); color: var(--bg);
            width: 30px; height: 30px; border-radius: var(--radius-full);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; transition: background var(--dur);
        }
        .header-search button:hover { background: var(--primary-dark); }

        /* ========== 主内容区 ========== */
        .main-content { padding-top: var(--header-height); }

        /* ========== 面包屑 ========== */
        .breadcrumb-bar {
            background: var(--bg); border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }
        .breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--text-third); flex-wrap: wrap;
        }
        .breadcrumb a { color: var(--text-secondary); transition: color var(--dur); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep { color: var(--text-light); }

        /* ========== 标签头部 ========== */
        .tag-hero {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--purple-light) 100%);
            padding: 44px 0 40px;
        }
        .tag-hero-inner {
            display: flex; align-items: center; gap: 18px;
        }
        .tag-hero-icon {
            width: 68px; height: 68px; border-radius: 18px;
            background: linear-gradient(135deg, var(--purple), var(--purple-dark));
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: var(--bg); flex-shrink: 0;
            box-shadow: 0 6px 18px rgba(var(--purple-rgb),.25);
        }
        .tag-hero-title {
            font-size: 26px; font-weight: 800; color: var(--text);
            margin-bottom: 4px;
        }
        .tag-hero-title .hash {
            color: #7c3aed; margin-right: 2px;
        }
        .tag-hero-desc {
            font-size: 14px; color: var(--text-third);
        }
        .tag-hero-count {
            display: inline-flex; align-items: center; gap: 4px;
            margin-top: 6px; font-size: 13px; color: var(--text-third);
        }

        /* ========== 排序栏 ========== */
        .sort-bar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 0;
        }
        .sort-bar-total { font-size: 14px; color: var(--text-third); }
        .sort-bar-actions { display: flex; align-items: center; gap: 8px; }
        .sort-btn {
            padding: 6px 14px; border-radius: var(--radius-full);
            font-size: 13px; color: var(--text-secondary);
            border: 1px solid var(--border); background: var(--bg);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur); cursor: pointer;
        }
        .sort-btn:hover { border-color: var(--primary); color: var(--primary); }
        .sort-btn.active {
            background: var(--primary); color: var(--bg); border-color: var(--primary);
        }

        /* ========== 软件卡片网格 ========== */
        .software-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .software-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px;
            transition: transform var(--dur), box-shadow var(--dur);
            position: relative; overflow: hidden;
        }
        .software-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }
        .software-card-badge {
            position: absolute; top: 0; right: 0;
            background: var(--accent); color: var(--bg);
            font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 0 0 0 var(--radius);
        }
        .software-card-header {
            display: flex; align-items: center; gap: 12px; margin-bottom: 12px;
        }
        .software-card-icon {
            width: 48px; height: 48px; border-radius: var(--radius);
            background: var(--bg-muted); display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden;
        }
        .software-card-icon img { width: 100%; height: 100%; object-fit: cover; }
        .software-card-icon i { font-size: 24px; color: var(--primary); }
        .software-card-name {
            font-size: 15px; font-weight: 600; color: var(--text);
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .software-card-platform { font-size: 12px; color: var(--text-third); }
        .software-card-summary {
            font-size: 13px; color: var(--text-secondary);
            line-height: 1.5; margin-bottom: 12px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden; min-height: 39px;
        }
        .software-card-meta {
            display: flex; align-items: center; justify-content: space-between;
            padding-top: 12px; border-top: 1px solid var(--border);
        }
        .software-card-rating {
            display: flex; align-items: center; gap: 4px;
            font-size: 12px; color: var(--warning);
        }
        .software-card-rating i { font-size: 12px; }
        .software-card-rating span { color: var(--text-third); }
        .software-card-downloads {
            font-size: 12px; color: var(--text-third);
            display: flex; align-items: center; gap: 4px;
        }

        /* ========== 分页 ========== */
        .pagination-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 6px; margin-top: 32px; padding-top: 24px; flex-wrap: wrap;
        }
        .pagination-bar a, .pagination-bar span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 36px; height: 36px; border-radius: var(--radius);
            font-size: 14px; color: var(--text-secondary);
            border: 1px solid var(--border); transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .pagination-bar a:hover { border-color: var(--primary); color: var(--primary); }
        .pagination-bar .active {
            background: var(--primary); color: var(--bg); border-color: var(--primary);
        }
        .pagination-bar .disabled {
            color: var(--text-light); pointer-events: none; opacity: .5;
        }

        /* ========== 相关标签区域 ========== */
        .related-tags-section {
            margin-top: 48px; padding: 32px 0;
            border-top: 1px solid var(--border);
        }
        .related-tags-title {
            font-size: 16px; font-weight: 700; color: var(--text);
            margin-bottom: 16px;
        }
        .related-tags {
            display: flex; flex-wrap: wrap; gap: 10px;
        }
        .related-tag {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 6px 14px; border-radius: var(--radius-full);
            font-size: 13px; color: var(--text-secondary);
            background: var(--bg-muted); border: 1px solid var(--border);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .related-tag:hover {
            background: var(--primary-lighter); border-color: var(--primary-light);
            color: var(--primary);
        }

        /* 空状态 */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 48px; color: var(--text-light); display: block; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; color: var(--text-third); }
        .empty-state .explore-link {
            display: inline-block; margin-top: 16px; padding: 8px 24px;
            background: var(--primary); color: var(--bg); border-radius: var(--radius-full);
            font-size: 14px; transition: background var(--dur);
        }
        .empty-state .explore-link:hover { background: var(--primary-dark); }

        /* ========== 骨架屏 ========== */
        .skeleton { border-radius: 6px; background: linear-gradient(90deg, var(--bg-muted) 25%, var(--border) 50%, var(--bg-muted) 75%); background-size: 200% 100%; animation: shimmer 1.4s ease infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .skeleton-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px; min-height: 160px;
        }
        .skeleton-card .sk-icon { width: 48px; height: 48px; border-radius: var(--radius); flex-shrink: 0; }
        .skeleton-card .sk-line { height: 14px; margin-bottom: 8px; border-radius: 4px; }
        .skeleton-card .sk-line.thin { height: 12px; }
        .skeleton-card .sk-line.short { width: 60%; }
        .skeleton-card .sk-meta { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; margin-top: 12px; border-top: 1px solid var(--border); }
        .skeleton-card .sk-meta .sk-meta-item { width: 60px; height: 12px; border-radius: 4px; }

        /* ========== Toast通知 ========== */
        .toast {
            display: none; position: fixed; top: 80px; left: 50%;
            transform: translateX(-50%); z-index: 9999;
            padding: 12px 28px; border-radius: var(--radius);
            font-size: 14px; font-weight: 500; white-space: nowrap;
            animation: toastIn .3s var(--ease-out);
            box-shadow: var(--shadow-lg);
        }
        .toast.success { background: var(--success); color: var(--bg); }
        .toast.error { background: var(--danger); color: var(--bg); }
        .toast.warning { background: var(--warning); color: var(--bg); }
        @keyframes toastIn { from { opacity: 0; transform: translateX(-50%) translateY(-8px); } to { opacity: 1; transform: translateX(-50%) translateY(0); } }

        /* ========== 重试按钮 ========== */
        .retry-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 20px; border: 1px solid var(--primary);
            background: var(--bg); color: var(--primary);
            border-radius: var(--radius-full); font-size: 13px;
            cursor: pointer; transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .retry-btn:hover { background: var(--primary); color: var(--bg); }

        /* ========== 页脚 ========== */
        .footer {
            background: var(--bg-dark); color: var(--text-footer);
            padding: 40px 0 24px; margin-top: 48px;
        }
        .footer-inner {
            max-width: var(--max-width); margin: 0 auto; padding: 0 20px;
        }
        .footer-links {
            display: flex; flex-wrap: wrap; gap: 16px 32px;
            margin-bottom: 20px; padding-bottom: 20px;
            border-bottom: 1px solid var(--border-footer);
        }
        .footer-links a { font-size: 13px; transition: color var(--dur); }
        .footer-links a:hover { color: var(--bg); }
        .footer-copyright { font-size: 13px; }

        /* ========== 响应式 ========== */
        @media (max-width: 1024px) {
            .software-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .software-grid { grid-template-columns: 1fr; }
            .tag-hero { padding: 30px 0 26px; }
            .tag-hero-icon { width: 52px; height: 52px; font-size: 22px; border-radius: 14px; }
            .tag-hero-title { font-size: 22px; }
            .header-nav { display: none; }
            .sort-bar { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
        @media (max-width: 480px) {
            .tag-hero-inner { gap: 14px; }
            .tag-hero-icon { width: 44px; height: 44px; font-size: 20px; border-radius: 12px; }
            .tag-hero-title { font-size: 20px; }
        }
        /* 无障碍 - 跳过导航 */
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .sr-only-focusable:focus{position:static;width:auto;height:auto;padding:8px 16px;margin:0;overflow:visible;clip:auto;white-space:normal;background:var(--primary);color:var(--bg);z-index:9999;border-radius:0 0 var(--radius) var(--radius);text-decoration:none;font-weight:500}
        @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <a href="#main-content" class="sr-only sr-only-focusable">跳到主要内容</a>
    {{-- 头部导航（公共 partial：Logo / 导航 / 搜索 / 登录与账号菜单） --}}
    @include('niuren.boxcode::Home.partials.header')

    <main id="main-content" class="main-content">
        {{-- 面包屑 --}}
        <div class="breadcrumb-bar">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ boxcode_url() }}"><i class="fa fa-home"></i> 首页</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>标签</span>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>#{{ $tag }}</span>
                </div>
            </div>
        </div>

        {{-- 标签头部 --}}
        <section class="tag-hero">
            <div class="container">
                <div class="tag-hero-inner">
                    <div class="tag-hero-icon">
                        <i class="fa fa-tag"></i>
                    </div>
                    <div>
                        <h1 class="tag-hero-title">
                            <span class="hash">#</span>{{ $tag }}
                        </h1>
                        <p class="tag-hero-desc">标签「{{ $tag }}」下的软件合集</p>
                        <div class="tag-hero-count" id="tagTotalCount">
                            <i class="fa fa-spinner fa-spin"></i> 加载中...
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 软件列表区域 --}}
        <section class="section" style="padding-top:24px;">
            <div class="container">
                {{-- 排序栏 --}}
                <div class="sort-bar" id="sortBar">
                    <div class="sort-bar-total" id="sortBarTotal">共找到 <strong>--</strong> 个软件</div>
                    <div class="sort-bar-actions">
                        <button type="button" class="sort-btn active" data-sort="default">默认</button>
                        <button type="button" class="sort-btn" data-sort="latest">最新</button>
                        <button type="button" class="sort-btn" data-sort="downloads">最多下载</button>
                        <button type="button" class="sort-btn" data-sort="rating">最高评分</button>
                    </div>
                </div>

                {{-- 软件卡片网格 --}}
                <div class="software-grid" id="softwareGrid">
                    {{-- 通过AJAX加载列表 --}}
                </div>

                {{-- 分页容器 --}}
                <div class="pagination-bar" id="paginationBar"></div>

                {{-- 相关标签 --}}
                <div class="related-tags-section" id="relatedTagsSection" style="display:none;">
                    <h3 class="related-tags-title"><i class="fa fa-tags"></i> 相关标签</h3>
                    <div class="related-tags" id="relatedTags"></div>
                </div>
            </div>
        </section>
    </main>

    {{-- Toast消息 --}}
    <div class="toast" id="toast"></div>

    {{-- 页脚 --}}
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-links">
                <a href="{{ boxcode_url('/pc') }}">PC端软件</a>
                <a href="{{ boxcode_url('/mobile') }}">移动端软件</a>
                <a href="{{ boxcode_url('/web') }}">Web类工具</a>
                <a href="{{ boxcode_url('/other') }}">其他平台</a>
                <a href="{{ boxcode_url('/search') }}">搜索软件</a>
                <a href="{{ boxcode_url('/legal/terms') }}">用户协议</a>
                <a href="{{ boxcode_url('/legal/privacy') }}">隐私政策</a>
                <a href="{{ boxcode_url('/legal/disclaimer') }}">免责声明</a>
                <a href="{{ boxcode_url('/legal/dmca') }}">DMCA指引</a>
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} {{ config('apps.niuren.boxcode.site_name', '盒码') }}. All rights reserved.</p>
        </div>
    </footer>

    <script>
    (function(){
        var tag = {!! json_encode($tag, JSON_UNESCAPED_UNICODE) !!};
        var apiBase = '/api/niuren/boxcode/v1';
        var homeBase = @json(boxcode_url());
        var currentPage = 1;
        var currentSort = 'default';
        var isLoading = false; // 防重复加载

        // Toast通知
        function showToast(msg, type) {
            var el = document.getElementById('toast');
            el.textContent = msg;
            el.className = 'toast ' + (type || 'success');
            el.style.display = 'block';
            clearTimeout(el._timer);
            el._timer = setTimeout(function(){ el.style.display = 'none'; }, 3000);
        }

        // 渲染骨架屏卡片（6个占位）
        function renderSkeletonCards() {
            var html = '';
            for (var i = 0; i < 6; i++) {
                html += '<div class="skeleton-card">' +
                    '<div style="display:flex;align-items:center;margin-bottom:12px;">' +
                        '<div class="skeleton sk-icon"></div>' +
                        '<div style="flex:1;">' +
                            '<div class="skeleton sk-line"></div>' +
                            '<div class="skeleton sk-line thin short"></div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="skeleton sk-line thin"></div>' +
                    '<div class="skeleton sk-line thin short"></div>' +
                    '<div class="sk-meta">' +
                        '<div class="skeleton sk-meta-item"></div>' +
                        '<div class="skeleton sk-meta-item"></div>' +
                    '</div>' +
                '</div>';
            }
            return html;
        }

        // 渲染错误状态+重试按钮
        function renderError(retryFn) {
            return '<div class="empty-state">' +
                '<i class="fa fa-exclamation-circle" style="color:var(--danger);"></i>' +
                '<p>加载失败，请重试</p>' +
                '<button class="retry-btn" onclick="(' + retryFn.toString() + ')()">' +
                    '<i class="fa fa-refresh"></i> 重新加载' +
                '</button>' +
            '</div>';
        }

        function formatNum(n) {
            if (n >= 10000) return (n / 10000).toFixed(1) + '万';
            if (n >= 1000) return (n / 1000).toFixed(1) + 'k';
            return String(n);
        }

        function starHtml(avg) {
            var r = Math.round(avg), h = '';
            for (var i = 1; i <= 5; i++) {
                h += '<i class="fa ' + (i <= r ? 'fa-star' : 'fa-star-o') + '"></i>';
            }
            return h;
        }

        function platformLabel(p) {
            var map = { pc: 'PC端', mobile: '移动端', web: 'Web类', other: '其他' };
            return map[p] || p || '';
        }

        function renderCard(item) {
            var iconHtml = item.icon
                ? '<img src="' + item.icon + '" alt="' + item.name + '" loading="lazy">'
                : '<i class="fa fa-cube"></i>';
            return '<a href="' + homeBase + '/software/' + item.slug + '" class="software-card">' +
                '<div class="software-card-header">' +
                    '<div class="software-card-icon">' + iconHtml + '</div>' +
                    '<div>' +
                        '<div class="software-card-name">' + item.name + '</div>' +
                        '<div class="software-card-platform">' + platformLabel(item.platform) + '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="software-card-summary">' + (item.summary || '暂无简介') + '</div>' +
                '<div class="software-card-meta">' +
                    '<div class="software-card-rating">' + starHtml(item.rating_avg) + ' <span>' + (item.rating_avg || 0).toFixed(1) + '</span></div>' +
                    '<div class="software-card-downloads"><i class="fa fa-download"></i> ' + formatNum(item.download_count) + '</div>' +
                '</div>' +
            '</a>';
        }

        function renderPagination(currentPg, lastPg, total) {
            if (lastPg <= 1) return '';
            var html = '<span>共 ' + total + ' 个软件</span>';
            if (currentPg > 1) {
                html += '<a href="javascript:void(0)" onclick="window._tagPage.goPage(' + (currentPg - 1) + ')" aria-label="上一页"><i class="fa fa-angle-left"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-left"></i></span>';
            }
            var start = Math.max(1, currentPg - 2);
            var end = Math.min(lastPg, currentPg + 2);
            if (start > 1) {
                html += '<a href="javascript:void(0)" onclick="window._tagPage.goPage(1)" aria-label="第1页">1</a>';
                if (start > 2) html += '<span class="disabled">...</span>';
            }
            for (var p = start; p <= end; p++) {
                if (p === currentPg) {
                    html += '<span class="active" aria-current="page">' + p + '</span>';
                } else {
                    html += '<a href="javascript:void(0)" onclick="window._tagPage.goPage(' + p + ')" aria-label="第' + p + '页">' + p + '</a>';
                }
            }
            if (end < lastPg) {
                if (end < lastPg - 1) html += '<span class="disabled">...</span>';
                html += '<a href="javascript:void(0)" onclick="window._tagPage.goPage(' + lastPg + ')" aria-label="第' + lastPg + '页">' + lastPg + '</a>';
            }
            if (currentPg < lastPg) {
                html += '<a href="javascript:void(0)" onclick="window._tagPage.goPage(' + (currentPg + 1) + ')" aria-label="下一页"><i class="fa fa-angle-right"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-right"></i></span>';
            }
            return html;
        }

        function loadPage(page) {
            if (isLoading) return;
            isLoading = true;
            currentPage = page;

            var grid = document.getElementById('softwareGrid');
            var paginationBar = document.getElementById('paginationBar');
            var sortBarTotal = document.getElementById('sortBarTotal');
            var tagTotalCount = document.getElementById('tagTotalCount');

            // 显示骨架屏
            grid.innerHTML = renderSkeletonCards();

            var url = apiBase + '/search?q=' + encodeURIComponent(tag) + '&order_by=' + currentSort + '&page=' + page;
            fetch(url)
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading = false;
                    if (res.code === 0 && res.data && res.data.length) {
                        grid.innerHTML = res.data.map(renderCard).join('');
                        paginationBar.innerHTML = renderPagination(res.current_page, res.last_page, res.total);
                        sortBarTotal.innerHTML = '共找到 <strong>' + res.total + '</strong> 个软件';
                        tagTotalCount.innerHTML = '<i class="fa fa-database"></i> 共 ' + res.total + ' 个软件';
                    } else {
                        grid.innerHTML = '<div class="empty-state">' +
                            '<i class="fa fa-tag"></i>' +
                            '<p>暂无与「{{ $tag }}」相关的软件</p>' +
                            '<p style="font-size:13px;color:var(--text-light);margin-top:4px;">该标签下暂时没有收录软件，试试其他标签</p>' +
                            '<a href="' + homeBase + '" class="explore-link"><i class="fa fa-home"></i> 返回首页</a>' +
                        '</div>';
                        paginationBar.innerHTML = '';
                        sortBarTotal.innerHTML = '共找到 <strong>0</strong> 个软件';
                        tagTotalCount.innerHTML = '<i class="fa fa-database"></i> 暂无软件';
                    }
                })
                .catch(function(){
                    isLoading = false;
                    grid.innerHTML = renderError(_retryLoad);
                    sortBarTotal.innerHTML = '共找到 <strong>--</strong> 个软件';
                });
        }

        function _retryLoad() {
            loadPage(currentPage);
        }

        function goPage(page) {
            loadPage(page);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // 排序按钮事件
        function sortBtnsClickHandler(btn) {
            var sortBtns = document.querySelectorAll('#sortBar .sort-btn');
            sortBtns.forEach(function(b){ b.classList.remove('active'); });
            btn.classList.add('active');
            currentSort = btn.getAttribute('data-sort');
            loadPage(1);
        }

        function bindSortEvents() {
            var sortBtns = document.querySelectorAll('#sortBar .sort-btn');
            sortBtns.forEach(function(btn) {
                btn.addEventListener('click', function(){
                    sortBtnsClickHandler(btn);
                });
            });
        }

        // 搜索表单前端校验
        function validateSearch(form, inputEl) {
            var keyword = inputEl.value.trim();
            if (!keyword) {
                showToast('请输入搜索关键词', 'warning');
                return false;
            }
            if (keyword.length < 2) {
                showToast('关键词至少输入2个字符', 'warning');
                return false;
            }
            return true;
        }

        // 绑定头部搜索校验
        (function bindHeaderSearch(){
            var form = document.querySelector('.header-search');
            if (form) {
                form.addEventListener('submit', function(e){
                    var input = form.querySelector('input[name="q"]');
                    if (!validateSearch(form, input)) {
                        e.preventDefault();
                    }
                });
            }
        })();

        // 暴露到全局，供分页链接调用
        window._tagPage = { goPage: goPage };

        // 初始加载
        loadPage(1);
        bindSortEvents();
    })();
</script>
    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>