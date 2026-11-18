<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $developer->name }} - 开发者主页 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="{{ $developer->slogan ?: $developer->name . '的开发作品列表' }}">
    <meta name="keywords" content="{{ $developer->name }},开发者,软件作品,{{ config('apps.niuren.boxcode.site_name', '盒码') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/developer/' . $developer->identifier)) }}">
    {{-- JSON-LD Person/Organization --}}
    @if($developer->type === '个人')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Person",
        "name": "{{ $developer->name }}",
        "url": "{{ url(boxcode_url('/developer/' . $developer->identifier)) }}",
        "description": "{{ $developer->slogan ?: $developer->name }}"
        @if($developer->website)
        ,"sameAs": ["{{ $developer->website }}"]
        @endif
    }
    </script>
    @else
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ $developer->enterprise_name ?: $developer->name }}",
        "url": "{{ url(boxcode_url('/developer/' . $developer->identifier)) }}",
        "description": "{{ $developer->slogan ?: ($developer->enterprise_name ?: $developer->name) }}"
        @if($developer->website)
        ,"sameAs": ["{{ $developer->website }}"]
        @endif
    }
    </script>
    @endif
    {{-- JSON-LD BreadcrumbList --}}
    @php
        $breadcrumbItems = [
            ['name' => config('apps.niuren.boxcode.site_name', '盒码'), 'url' => url(boxcode_url())],
            ['name' => $developer->name . ' - 开发者主页', 'url' => url(boxcode_url('/developer/' . $developer->identifier))]
        ];
    @endphp
    @include('niuren.boxcode::Home.partials.json-ld-breadcrumb', ['breadcrumbItems' => $breadcrumbItems])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root {
            --primary: #2563eb; --primary-dark: #1d4ed8; --primary-deep: #1e40af;
            --primary-light: #dbeafe; --primary-lighter: #eff6ff; --primary-rgb: 37, 99, 235;
            --accent: #f97316; --success: #16a34a; --success-light: #dcfce7;
            --danger: #dc2626; --danger-light: #fee2e2;
            --warning: #f59e0b; --warning-light: #fef3c7;
            --text: #0f172a; --text-secondary: #475569; --text-third: #64748b; --text-light: #94a3b8;
            --bg: #ffffff; --bg-gray: #f8fafc; --bg-muted: #f1f5f9; --bg-dark: #0b1220;
            --border: #e2e8f0; --border-strong: #cbd5e1;
            --shadow: 0 1px 2px rgba(15,23,42,.04), 0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06), 0 6px 16px rgba(15,23,42,.08);
            --shadow-lg: 0 8px 20px rgba(15,23,42,.08), 0 20px 40px rgba(15,23,42,.08);
            --shadow-brand: 0 6px 18px rgba(37,99,235,.22);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --ease: cubic-bezier(.25,.46,.45,.94); --ease-out: cubic-bezier(.16,1,.3,1); --dur: .28s;
            --max-width: 1200px; --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95);
            --hero-start: #1e293b; --hero-end: #0f172a;
            --hero-bg-alpha: rgba(255,255,255,.1); --hero-bg-alpha-strong: rgba(255,255,255,.2);
            --hero-border-alpha: rgba(255,255,255,.15);
            --hero-text: rgba(255,255,255,.8); --hero-text-dim: rgba(255,255,255,.7);
            --hero-text-muted: rgba(255,255,255,.5); --hero-icon: rgba(255,255,255,.6);
            --hero-tag-blue: #93c5fd; --hero-tag-orange: #fdba74; --hero-tag-green: #86efac;
            --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1);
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
        .header-logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 700; color: var(--primary); }
        .header-logo i { font-size: 26px; }
        .header-nav { display: flex; align-items: center; gap: 32px; }
        .header-nav a { font-size: 14px; color: var(--text-secondary); transition: color var(--dur); font-weight: 500; }
        .header-nav a:hover, .header-nav a.active { color: var(--primary); }
        .header-search { display: flex; align-items: center; gap: 8px; background: var(--bg-muted); border-radius: var(--radius-full); padding: 8px 16px; transition: box-shadow var(--dur); }
        .header-search:focus-within { box-shadow: 0 0 0 3px rgba(var(--primary-rgb),.15); }
        .header-search input { border: none; outline: none; background: transparent; font-size: 14px; color: var(--text); width: 180px; }
        .header-search input::placeholder { color: var(--text-light); }
        .header-search button { border: none; background: var(--primary); color: var(--bg); width: 30px; height: 30px; border-radius: var(--radius-full); display: flex; align-items: center; justify-content: center; font-size: 14px; transition: background var(--dur); }
        .header-search button:hover { background: var(--primary-dark); }
        .main-content { padding-top: var(--header-height); }

        .breadcrumb-bar { background: var(--bg); border-bottom: 1px solid var(--border); padding: 14px 0; }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-third); flex-wrap: wrap; }
        .breadcrumb a { color: var(--text-secondary); transition: color var(--dur); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep { color: var(--text-light); }

        .dev-hero { background: linear-gradient(135deg, var(--hero-start) 0%, var(--hero-end) 100%); padding: 48px 0 40px; color: var(--bg); }
        .dev-hero-inner { display: flex; align-items: center; gap: 24px; }
        .dev-avatar { width: 96px; height: 96px; border-radius: 24px; background: var(--hero-bg-alpha); flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 3px solid var(--hero-border-alpha); }
        .dev-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .dev-avatar i { font-size: 44px; color: var(--hero-icon); }
        .dev-info { flex: 1; }
        .dev-name { font-size: 26px; font-weight: 800; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .dev-type-tag { padding: 2px 10px; border-radius: var(--radius-full); font-size: 12px; font-weight: 600; }
        .dev-type-tag.personal { background: rgba(37,99,235,.2); color: var(--hero-tag-blue); }
        .dev-type-tag.enterprise { background: rgba(249,115,22,.2); color: var(--hero-tag-orange); }
        .dev-type-tag.team { background: rgba(22,163,74,.2); color: var(--hero-tag-green); }
        .dev-slogan { font-size: 15px; color: var(--hero-text-dim); margin-top: 6px; }
        .dev-stats { display: flex; gap: 24px; margin-top: 14px; flex-wrap: wrap; }
        .dev-stat { display: flex; flex-direction: column; }
        .dev-stat-value { font-size: 20px; font-weight: 700; color: var(--bg); }
        .dev-stat-label { font-size: 12px; color: var(--hero-text-muted); }
        .dev-links { display: flex; gap: 10px; margin-top: 14px; flex-wrap: wrap; }
        .dev-link { display: inline-flex; align-items: center; gap: 4px; padding: 6px 14px; border-radius: var(--radius-full); background: var(--hero-bg-alpha); color: var(--hero-text); font-size: 13px; border: 1px solid var(--hero-border-alpha); transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur); }
        .dev-link:hover { background: var(--hero-bg-alpha-strong); color: var(--bg); }

        .dev-intro { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 24px; margin-top: -20px; position: relative; z-index: 1; }
        .dev-intro p { font-size: 14px; color: var(--text-secondary); line-height: 1.8; }

        .section { padding: 32px 0; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .section-title { font-size: 20px; font-weight: 700; color: var(--text); display: flex; align-items: center; gap: 8px; }
        .section-title i { color: var(--primary); }
        .section-count { font-size: 14px; color: var(--text-third); font-weight: 400; }

        .software-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .software-card { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px; transition: transform var(--dur), box-shadow var(--dur); position: relative; overflow: hidden; }
        .software-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); border-color: var(--primary-light); }
        .software-card-badge { position: absolute; top: 0; right: 0; background: var(--accent); color: var(--bg); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 0 0 0 var(--radius); }
        .software-card-source-badge { position: absolute; top: 0; right: 0; background: var(--success); color: var(--bg); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 0 0 0 var(--radius); }
        .software-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .software-card-icon { width: 48px; height: 48px; border-radius: var(--radius); background: var(--bg-muted); display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; }
        .software-card-icon img { width: 100%; height: 100%; object-fit: cover; }
        .software-card-icon i { font-size: 24px; color: var(--primary); }
        .software-card-name { font-size: 15px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .software-card-category { font-size: 12px; color: var(--text-third); }
        .software-card-summary { font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 39px; }
        .software-card-meta { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--border); }
        .software-card-rating { display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--warning); }
        .software-card-rating i { font-size: 12px; }
        .software-card-rating span { color: var(--text-third); }
        .software-card-downloads { font-size: 12px; color: var(--text-third); display: flex; align-items: center; gap: 4px; }

        .pagination-bar { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 32px; padding-top: 24px; flex-wrap: wrap; }
        .pagination-bar a, .pagination-bar span { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; border-radius: var(--radius); font-size: 14px; color: var(--text-secondary); border: 1px solid var(--border); transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur); }
        .pagination-bar a:hover { border-color: var(--primary); color: var(--primary); }
        .pagination-bar .active { background: var(--primary); color: var(--bg); border-color: var(--primary); }
        .pagination-bar .disabled { color: var(--text-light); pointer-events: none; opacity: .5; }

        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 48px; color: var(--text-light); display: block; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; color: var(--text-third); }

        /* Toast */
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(-50%) translateY(-12px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        .toast {
            position: fixed; top: 80px; left: 50%; transform: translateX(-50%);
            padding: 10px 24px; border-radius: var(--radius); font-size: 14px;
            z-index: 9999; display: none; animation: toastIn var(--dur) var(--ease-out);
            box-shadow: var(--shadow-md);
        }
        .toast.success { background: var(--success-light); color: var(--success); border: 1px solid var(--success); }
        .toast.error { background: var(--danger-light); color: var(--danger); border: 1px solid var(--danger); }
        .toast.warning { background: var(--warning-light); color: var(--warning); border: 1px solid var(--warning); }

        .footer { background: var(--bg-dark); color: var(--text-footer); padding: 40px 0 24px; margin-top: 48px; }
        .footer-inner { max-width: var(--max-width); margin: 0 auto; padding: 0 20px; }
        .footer-links { display: flex; flex-wrap: wrap; gap: 16px 32px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border-footer); }
        .footer-links a { font-size: 13px; transition: color var(--dur); }
        .footer-links a:hover { color: var(--bg); }
        .footer-copyright { font-size: 13px; }

        @media (max-width: 1024px) { .software-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .software-grid { grid-template-columns: 1fr; }
            .dev-hero-inner { flex-direction: column; align-items: center; text-align: center; }
            .dev-avatar { width: 80px; height: 80px; }
            .dev-name { font-size: 22px; justify-content: center; }
            .dev-stats { justify-content: center; }
            .dev-links { justify-content: center; }
            .header-nav { display: none; }
        }
        @media (max-width: 480px) {
            .dev-hero { padding: 32px 0 28px; }
            .dev-avatar { width: 64px; height: 64px; border-radius: 18px; }
            .dev-name { font-size: 20px; }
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
        <div class="breadcrumb-bar">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ boxcode_url() }}"><i class="fa fa-home"></i> 首页</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>开发者</span>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>{{ $developer->name }}</span>
                </div>
            </div>
        </div>

        <section class="dev-hero">
            <div class="container">
                <div class="dev-hero-inner">
                    <div class="dev-avatar">
                        @if($developer->avatar)
                            <img src="{{ $developer->avatar }}" alt="{{ $developer->name }}" loading="lazy">
                        @else
                            <i class="fa fa-user"></i>
                        @endif
                    </div>
                    <div class="dev-info">
                        <h1 class="dev-name">
                            {{ $developer->name }}
                            <span class="dev-type-tag {{ $developer->type }}">
                                @if($developer->type === 'enterprise')
                                    <i class="fa fa-building"></i> 企业
                                @elseif($developer->type === 'team')
                                    <i class="fa fa-users"></i> 团队
                                @else
                                    <i class="fa fa-user"></i> 个人
                                @endif
                            </span>
                            @if($developer->enterprise_name)
                            <span style="font-size:14px;font-weight:400;color:var(--hero-text-muted);">{{ $developer->enterprise_name }}</span>
                            @endif
                        </h1>
                        @if($developer->slogan)
                        <p class="dev-slogan">{{ $developer->slogan }}</p>
                        @endif
                        <div class="dev-stats">
                            <div class="dev-stat">
                                <span class="dev-stat-value">{{ $developer->software_count }}</span>
                                <span class="dev-stat-label">发布软件</span>
                            </div>
                            <div class="dev-stat">
                                <span class="dev-stat-value">{{ number_format($developer->total_downloads) }}</span>
                                <span class="dev-stat-label">累计下载</span>
                            </div>
                            <div class="dev-stat">
                                <span class="dev-stat-value">{{ $software->total() }}</span>
                                <span class="dev-stat-label">收录软件</span>
                            </div>
                        </div>
                        <div class="dev-links">
                            @if($developer->website)
                            <a href="{{ $developer->website }}" target="_blank" rel="nofollow noopener" class="dev-link">
                                <i class="fa fa-globe"></i> 官网
                            </a>
                            @endif
                            @if($developer->email)
                            <a href="mailto:{{ $developer->email }}" class="dev-link">
                                <i class="fa fa-envelope"></i> 邮箱
                            </a>
                            @endif
                            @if($developer->github)
                            <a href="{{ $developer->github }}" target="_blank" rel="nofollow noopener" class="dev-link">
                                <i class="fa fa-github"></i> GitHub
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($developer->introduction)
        <section class="container">
            <div class="dev-intro">
                <p>{{ $developer->introduction }}</p>
            </div>
        </section>
        @endif

        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fa fa-cubes"></i> 发布的软件
                        <span class="section-count">（共 {{ $software->total() }} 个）</span>
                    </h2>
                </div>

                @if($software->isNotEmpty())
                <div class="software-grid">
                    @foreach($software as $item)
                    <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="software-card">
                        @if($item->has_source_code)
                            <span class="software-card-source-badge"><i class="fa fa-code"></i> 开源</span>
                        @elseif($item->is_featured)
                            <span class="software-card-badge">推荐</span>
                        @endif
                        <div class="software-card-header">
                            <div class="software-card-icon">
                                @if($item->icon)
                                    <img src="{{ $item->icon }}" alt="{{ $item->name }}" loading="lazy">
                                @else
                                    <i class="fa fa-cube"></i>
                                @endif
                            </div>
                            <div>
                                <div class="software-card-name">{{ $item->name }}</div>
                                <div class="software-card-category">{{ $item->category->name ?? '' }}</div>
                            </div>
                        </div>
                        <div class="software-card-summary">{{ $item->summary ?: '暂无简介' }}</div>
                        <div class="software-card-meta">
                            <div class="software-card-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa {{ $i <= round($item->rating_avg) ? 'fa-star' : 'fa-star-o' }}"></i>
                                @endfor
                                <span>{{ number_format($item->rating_avg, 1) }}</span>
                            </div>
                            <div class="software-card-downloads">
                                <i class="fa fa-download"></i> {{ number_format($item->download_count) }}
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fa fa-inbox"></i>
                    <p>该开发者暂无发布软件</p>
                </div>
                @endif

                @if($software->hasPages())
                <div class="pagination-bar">
                    <span>共 {{ $software->total() }} 个软件</span>
                    @if($software->onFirstPage())
                        <span class="disabled"><i class="fa fa-angle-left"></i></span>
                    @else
                        <a href="{{ $software->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a>
                    @endif
                    @foreach($software->links()->elements[0] ?? [] as $page => $url)
                        @if($page == $software->currentPage())
                            <span class="active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="第{{ $page }}页">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($software->hasMorePages())
                        <a href="{{ $software->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a>
                    @else
                        <span class="disabled"><i class="fa fa-angle-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </section>
    </main>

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

    {{-- Toast --}}
    <div class="toast" id="toast"></div>

    <script>
    (function(){
        function showToast(msg, type) {
            var el = document.getElementById('toast');
            el.textContent = msg;
            el.className = 'toast ' + (type || 'success');
            el.style.display = 'block';
            el.style.animation = 'none';
            el.offsetHeight;
            el.style.animation = 'toastIn var(--dur) var(--ease-out)';
            setTimeout(function(){ el.style.display = 'none'; }, 3000);
        }

        window.validateSearch = function(form, inputEl) {
            var keyword = inputEl.value.trim();
            if (!keyword) {
                showToast('请输入搜索关键词', 'warning');
                inputEl.focus();
                return false;
            }
            if (keyword.length < 2) {
                showToast('搜索关键词至少输入2个字符', 'warning');
                inputEl.focus();
                return false;
            }
            return true;
        };
    })();
    </script>
    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>