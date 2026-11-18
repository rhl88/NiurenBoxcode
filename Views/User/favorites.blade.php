<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>我的收藏 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="我的收藏软件列表">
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
            --danger-hover: #b91c1c;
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
            --bg-alpha: rgba(255,255,255,.95);
            --purple-light: #ede9fe;
            --text-footer: rgba(255,255,255,.6);
            --border-footer: rgba(255,255,255,.1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: "PingFang SC", "Microsoft YaHei", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 14px; color: var(--text); background: var(--bg-gray);
            line-height: 1.6; -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        ul, ol { list-style: none; }
        button { cursor: pointer; font-family: inherit; }
        .container { max-width: var(--max-width); margin: 0 auto; padding: 0 20px; }

        /* ========== 头部导航 ========== */
        .header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            height: var(--header-height); background: var(--bg-alpha);
            backdrop-filter: blur(8px); border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
        }
        .header-inner {
            display: flex; align-items: center; justify-content: space-between;
            max-width: var(--max-width); width: 100%; margin: 0 auto; padding: 0 20px;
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
        .header-nav a:hover { color: var(--primary); }
        .header-search {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg-muted); border-radius: var(--radius-full);
            padding: 8px 16px; transition: box-shadow var(--dur);
        }
        .header-search:focus-within { box-shadow: 0 0 0 3px rgba(var(--primary-rgb),.15); }
        .header-search input { border: none; outline: none; background: transparent; font-size: 14px; color: var(--text); width: 180px; }
        .header-search input::placeholder { color: var(--text-light); }
        .header-search button {
            border: none; background: var(--primary); color: var(--bg);
            width: 30px; height: 30px; border-radius: var(--radius-full);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; transition: background var(--dur);
        }
        .header-search button:hover { background: var(--primary-dark); }
        .user-menu { display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--text-secondary); }
        .user-menu .user-avatar {
            width: 32px; height: 32px; border-radius: var(--radius-full);
            background: var(--primary-light); display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: var(--primary);
        }

        /* ========== 主内容区 ========== */
        .main-content { padding-top: var(--header-height); }

        /* ========== 面包屑 ========== */
        .breadcrumb-bar { background: var(--bg); border-bottom: 1px solid var(--border); padding: 14px 0; }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-third); }
        .breadcrumb a { color: var(--text-secondary); transition: color var(--dur); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep { color: var(--text-light); }

        /* ========== 用户中心头部 ========== */
        .user-hero {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--purple-light) 100%);
            padding: 32px 0 28px;
        }
        .user-hero-inner { display: flex; align-items: center; justify-content: space-between; }
        .user-hero-info h1 { font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .user-hero-info p { font-size: 13px; color: var(--text-third); }
        .user-hero-stats { display: flex; gap: 28px; }
        .user-stat { text-align: center; }
        .user-stat .num { font-size: 22px; font-weight: 700; color: var(--primary); }
        .user-stat .label { font-size: 12px; color: var(--text-third); margin-top: 2px; }

        /* ========== Tab 导航 ========== */
        .user-tabs {
            background: var(--bg); border-bottom: 1px solid var(--border);
            position: sticky; top: var(--header-height); z-index: 100;
        }
        .user-tabs-inner { display: flex; align-items: center; gap: 0; }
        .user-tab {
            padding: 12px 20px; font-size: 14px; font-weight: 500;
            color: var(--text-secondary); white-space: nowrap;
            border-bottom: 2px solid transparent;
            transition: color var(--dur), border-color var(--dur);
        }
        .user-tab:hover { color: var(--primary); }
        .user-tab.active { color: var(--primary); border-bottom-color: var(--primary); }
        .user-tab .badge {
            display: inline-block; background: var(--danger); color: var(--bg);
            font-size: 11px; padding: 1px 6px; border-radius: 10px;
            margin-left: 4px; min-width: 18px; text-align: center;
        }

        /* ========== 内容区域 ========== */
        .section { padding: 32px 0; }

        /* 软件卡片网格 */
        .software-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .software-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px;
            transition: transform var(--dur), box-shadow var(--dur);
            position: relative; overflow: hidden; display: block;
        }
        .software-card:hover {
            transform: translateY(-4px); box-shadow: var(--shadow-lg);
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
        .software-card-category { font-size: 12px; color: var(--text-third); }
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
        .software-card-rating { display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--warning); }
        .software-card-rating i { font-size: 12px; }
        .software-card-rating span { color: var(--text-third); }
        .software-card-downloads { font-size: 12px; color: var(--text-third); display: flex; align-items: center; gap: 4px; }

        /* 取消收藏按钮 */
        .card-unfavorite {
            position: absolute; top: 12px; right: 12px; z-index: 10;
            width: 28px; height: 28px; border-radius: var(--radius-full);
            background: var(--bg); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            color: var(--danger); font-size: 12px; transition: opacity var(--dur), transform var(--dur), box-shadow var(--dur);
            opacity: 0;
        }
        .software-card:hover .card-unfavorite { opacity: 1; }
        .card-unfavorite:hover { background: var(--danger); color: var(--bg); border-color: var(--danger); }

        /* 空状态 */
        .empty-state { text-align: center; padding: 80px 20px; grid-column: 1 / -1; }
        .empty-state i { font-size: 56px; color: var(--text-light); display: block; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; color: var(--text-third); margin-bottom: 8px; }
        .empty-state .empty-action { margin-top: 20px; }
        .empty-action a {
            display: inline-block; padding: 10px 24px;
            background: var(--primary); color: var(--bg); border-radius: var(--radius-full);
            font-size: 14px; font-weight: 500; transition: background var(--dur);
        }
        .empty-action a:hover { background: var(--primary-dark); }

        /* 骨架屏 */
        .skeleton { border-radius: 6px; background: linear-gradient(90deg, var(--bg-muted) 25%, var(--border) 50%, var(--bg-muted) 75%); background-size: 200% 100%; animation: shimmer 1.4s ease infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* 分页 */
        .pagination-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 6px; margin-top: 32px; padding-top: 24px;
        }
        .pagination-bar a, .pagination-bar span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 36px; height: 36px; border-radius: var(--radius);
            font-size: 14px; color: var(--text-secondary);
            border: 1px solid var(--border); transition: opacity var(--dur), transform var(--dur), box-shadow var(--dur);
        }
        .pagination-bar a:hover { border-color: var(--primary); color: var(--primary); }
        .pagination-bar .active { background: var(--primary); color: var(--bg); border-color: var(--primary); }
        .pagination-bar .disabled { color: var(--text-light); pointer-events: none; opacity: .5; }

        /* Toast */
        .toast {
            position: fixed; top: 80px; left: 50%; transform: translateX(-50%);
            z-index: 9999; padding: 10px 24px; border-radius: var(--radius-full);
            font-size: 14px; font-weight: 500; box-shadow: var(--shadow-lg);
            animation: toastIn .3s var(--ease-out);
        }
        .toast-success { background: var(--success); color: var(--bg); }
.toast-error { background: var(--danger); color: var(--bg); }
.toast-warning { background: var(--warning); color: var(--bg); }
@keyframes toastIn { from { opacity: 0; transform: translateX(-50%) translateY(-8px); } to { opacity: 1; transform: translateX(-50%) translateY(0); } }

        /* 自定义确认弹窗 */
        .confirm-mask {
            position: fixed; inset: 0; z-index: 10000;
            background: rgba(15, 23, 42, .45);
            display: flex; align-items: center; justify-content: center;
            padding: 20px; opacity: 0; transition: opacity .2s ease;
        }
        .confirm-mask.show { opacity: 1; }
        .confirm-dialog {
            width: 100%; max-width: 360px; background: var(--bg, #fff);
            border-radius: 16px; padding: 28px 24px 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .16); text-align: center;
            transform: scale(.92); transition: transform .2s ease;
        }
        .confirm-mask.show .confirm-dialog { transform: scale(1); }
        .confirm-icon { font-size: 40px; color: var(--warning, #f59e0b); margin-bottom: 12px; }
        .confirm-title { font-size: 17px; font-weight: 600; color: var(--text, #0f172a); margin-bottom: 8px; }
        .confirm-message { font-size: 14px; color: var(--text-secondary, #475569); line-height: 1.6; margin-bottom: 22px; white-space: pre-line; }
        .confirm-actions { display: flex; gap: 12px; }
        .confirm-btn {
            flex: 1; padding: 11px 0; border: none; border-radius: var(--radius-full, 999px);
            font-size: 14px; font-weight: 500; cursor: pointer; transition: background-color .2s, color .2s;
        }
        .confirm-cancel { background: #f1f5f9; color: var(--text-secondary, #475569); }
        .confirm-cancel:hover { background: #e2e8f0; }
        .confirm-ok { background: var(--danger, #dc2626); color: #fff; }
        .confirm-ok:hover { background: var(--danger-hover, #b91c1c); }

        /* 页脚 */
        .footer {
            background: var(--bg-dark); color: var(--text-footer);
            padding: 40px 0 24px; margin-top: 48px;
        }
        .footer-inner { max-width: var(--max-width); margin: 0 auto; padding: 0 20px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 16px 32px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-footer); }
        .footer-links a { font-size: 13px; transition: color var(--dur); }
        .footer-links a:hover { color: var(--bg); }
        .footer-copyright { font-size: 13px; }

        @media (max-width: 1024px) { .software-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .software-grid { grid-template-columns: 1fr; }
            .header-nav { display: none; }
            .user-hero { padding: 24px 0; }
            .user-hero-inner { flex-direction: column; gap: 16px; }
            .user-hero-stats { gap: 20px; }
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
                    <span>我的收藏</span>
                </div>
            </div>
        </div>

        {{-- 用户中心头部 --}}
        <section class="user-hero">
            <div class="container">
                <div class="user-hero-inner">
                    <div class="user-hero-info">
                        <h1>我的收藏</h1>
                        <p>您收藏的软件列表，方便快速找到喜欢的软件</p>
                    </div>
                    <div class="user-hero-stats">
                        <div class="user-stat">
                            <div class="num" id="favoriteCount">-</div>
                            <div class="label">收藏数</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tab 导航 --}}
        <nav class="user-tabs">
            <div class="container">
                <div class="user-tabs-inner">
                    <a href="{{ boxcode_url('/user/favorites') }}" class="user-tab active"><i class="fa fa-heart"></i> 收藏列表</a>
                    <a href="{{ boxcode_url('/user/comments') }}" class="user-tab"><i class="fa fa-comments"></i> 我的评论</a>
                    <a href="{{ boxcode_url('/user/developer/apply') }}" class="user-tab"><i class="fa fa-user-circle-o"></i> 开发者入驻</a>
                </div>
            </div>
        </nav>

        {{-- 收藏列表 --}}
        <section class="section">
            <div class="container">
                <div class="software-grid" id="favoriteGrid">
                    {{-- 骨架屏占位 --}}
                </div>
                <div class="pagination-bar" id="paginationBar"></div>
            </div>
        </section>
    </main>

    {{-- 页脚 --}}
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-links">
                <a href="{{ boxcode_url('/pc') }}">PC端软件</a>
                <a href="{{ boxcode_url('/mobile') }}">移动端软件</a>
                <a href="{{ boxcode_url('/web') }}">Web类工具</a>
                <a href="{{ boxcode_url('/other') }}">其他平台</a>
                <a href="{{ boxcode_url('/search') }}">搜索软件</a>
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} {{ config('apps.niuren.boxcode.site_name', '盒码') }}. All rights reserved.</p>
        </div>
    </footer>

    <script>
    (function(){
        var apiBase = '/api/user/niuren/boxcode/v1';
        var homeBase = @json(boxcode_url());
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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

        function showToast(msg, type) {
            var old = document.querySelector('.toast');
            if (old) { old.remove(); }
            var t = document.createElement('div');
            t.className = 'toast toast-' + (type || 'success');
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(function(){ t.remove(); }, 2500);
        }

        // 自定义确认弹窗，返回 Promise<boolean>，替代原生 confirm 保持风格统一
        function showConfirm(message, options) {
            options = options || {};
            var title = options.title || '操作确认';
            var okText = options.okText || '确定';
            var cancelText = options.cancelText || '取消';
            return new Promise(function(resolve) {
                var old = document.querySelector('.confirm-mask');
                if (old) { old.remove(); }
                var mask = document.createElement('div');
                mask.className = 'confirm-mask';
                mask.innerHTML =
                    '<div class="confirm-dialog" role="dialog" aria-modal="true">' +
                        '<div class="confirm-icon"><i class="fa fa-exclamation-circle"></i></div>' +
                        '<div class="confirm-title">' + title + '</div>' +
                        '<div class="confirm-message">' + message + '</div>' +
                        '<div class="confirm-actions">' +
                            '<button type="button" class="confirm-btn confirm-cancel">' + cancelText + '</button>' +
                            '<button type="button" class="confirm-btn confirm-ok">' + okText + '</button>' +
                        '</div>' +
                    '</div>';
                document.body.appendChild(mask);
                requestAnimationFrame(function(){ mask.classList.add('show'); });
                var settled = false;
                function close(result) {
                    if (settled) return;
                    settled = true;
                    mask.classList.remove('show');
                    setTimeout(function(){ mask.remove(); }, 200);
                    resolve(result);
                }
                mask.querySelector('.confirm-cancel').addEventListener('click', function(){ close(false); });
                mask.querySelector('.confirm-ok').addEventListener('click', function(){ close(true); });
                mask.addEventListener('click', function(e){ if (e.target === mask) close(false); });
                mask.querySelector('.confirm-ok').focus();
            });
        }

        function validateSearch(form, inputEl) {
            var q = inputEl.value.trim();
            if (!q) { showToast('请输入搜索关键词', 'warning'); return false; }
            if (q.length < 2) { showToast('搜索关键词至少2个字符', 'warning'); return false; }
            return true;
        }

        function renderCard(item) {
            var iconHtml = item.icon
                ? '<img src="' + item.icon + '" alt="' + item.name + '" loading="lazy">'
                : '<i class="fa fa-cube"></i>';
            return '<div class="software-card">' +
                '<button class="card-unfavorite" onclick="event.preventDefault(); event.stopPropagation(); unfavorite(' + item.id + ', this)" title="取消收藏">' +
                    '<i class="fa fa-times"></i>' +
                '</button>' +
                '<a href="' + homeBase + '/software/' + item.slug + '" style="display:block;">' +
                    '<div class="software-card-header">' +
                        '<div class="software-card-icon">' + iconHtml + '</div>' +
                        '<div>' +
                            '<div class="software-card-name">' + item.name + '</div>' +
                            '<div class="software-card-category">' + (item.category_name || '') + '</div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="software-card-summary">' + (item.summary || '暂无简介') + '</div>' +
                    '<div class="software-card-meta">' +
                        '<div class="software-card-rating">' + starHtml(item.rating_avg) + ' <span>' + (item.rating_avg || 0).toFixed(1) + '</span></div>' +
                        '<div class="software-card-downloads"><i class="fa fa-download"></i> ' + formatNum(item.download_count) + '</div>' +
                    '</div>' +
                '</a>' +
            '</div>';
        }

        function renderSkeleton() {
            var html = '';
            for (var i = 0; i < 6; i++) {
                html += '<div class="software-card"><div class="skeleton" style="height:48px;margin-bottom:12px;"></div><div class="skeleton" style="height:39px;margin-bottom:12px;"></div><div class="skeleton" style="height:24px;"></div></div>';
            }
            return html;
        }

        function renderPagination(currentPage, lastPage, total) {
            if (lastPage <= 1) return '<span>共 ' + total + ' 个收藏</span>';
            var html = '<span>共 ' + total + ' 个收藏</span>';
            if (currentPage > 1) {
                html += '<a href="javascript:;" onclick="loadFavorites(' + (currentPage - 1) + ')" aria-label="上一页"><i class="fa fa-angle-left"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-left"></i></span>';
            }
            for (var p = 1; p <= Math.min(lastPage, 7); p++) {
                if (p === currentPage) {
                    html += '<span class="active" aria-current="page">' + p + '</span>';
                } else {
                    html += '<a href="javascript:;" onclick="loadFavorites(' + p + ')" aria-label="第' + p + '页">' + p + '</a>';
                }
            }
            if (currentPage < lastPage) {
                html += '<a href="javascript:;" onclick="loadFavorites(' + (currentPage + 1) + ')" aria-label="下一页"><i class="fa fa-angle-right"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-right"></i></span>';
            }
            return html;
        }

        var isLoading = false;

        window.loadFavorites = function(page) {
            if (isLoading) return;
            isLoading = true;
            var grid = document.getElementById('favoriteGrid');
            var paginationBar = document.getElementById('paginationBar');
            var countEl = document.getElementById('favoriteCount');
            grid.innerHTML = renderSkeleton();

            fetch(apiBase + '/favorites?page=' + (page || 1) + '&limit=12')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading = false;
                    if (res.code === 0 && res.data && res.data.length) {
                        grid.innerHTML = res.data.map(renderCard).join('');
                        paginationBar.innerHTML = renderPagination(res.current_page, res.last_page, res.total);
                        if (countEl) countEl.textContent = res.total;
                    } else {
                        grid.innerHTML = '<div class="empty-state"><i class="fa fa-heart-o"></i><p>还没有收藏任何软件</p><div class="empty-action"><a href="' + homeBase + '">去发现好软件</a></div></div>';
                        paginationBar.innerHTML = '';
                        if (countEl) countEl.textContent = '0';
                    }
                })
                .catch(function(){
                    isLoading = false;
                    grid.innerHTML = '<div class="empty-state"><i class="fa fa-exclamation-circle"></i><p>加载失败，请刷新页面重试</p></div>';
                });
        };

        window.unfavorite = function(softwareId, btn) {
            if (btn.disabled) return;
            showConfirm('确定要取消收藏吗？', { title: '取消收藏', okText: '取消收藏' }).then(function(confirmed) {
                if (!confirmed) return;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';

            fetch('/api/niuren/boxcode/v1/favorite/' + softwareId + '/toggle', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-times"></i>';
                    if (res.code === 0) {
                        showToast('已取消收藏', 'success');
                        // 移除卡片
                        var card = btn.closest('.software-card');
                        if (card) {
                            card.style.transition = 'all 0.3s ease';
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.9)';
                            setTimeout(function(){ card.remove(); }, 300);
                        }
                        // 更新计数
                        var countEl = document.getElementById('favoriteCount');
                        if (countEl) {
                            var cur = parseInt(countEl.textContent) || 0;
                            countEl.textContent = Math.max(0, cur - 1);
                        }
                        // 如果清空了，刷新显示空状态
                        setTimeout(function(){
                            var grid = document.getElementById('favoriteGrid');
                            if (grid && grid.querySelectorAll('.software-card').length === 0) {
                                grid.innerHTML = '<div class="empty-state"><i class="fa fa-heart-o"></i><p>还没有收藏任何软件</p><div class="empty-action"><a href="' + homeBase + '">去发现好软件</a></div></div>';
                                document.getElementById('paginationBar').innerHTML = '';
                            }
                        }, 350);
                    } else {
                        showToast(res.msg || '操作失败', 'error');
                    }
                })
                .catch(function(){
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-times"></i>';
                    showToast('网络异常，请稍后重试', 'error');
                });
            });
        };

        // 初始加载
        loadFavorites(1);
    })();
    </script>
</body>
</html>