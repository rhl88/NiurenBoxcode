<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('apps.niuren.boxcode.site_name', '盒码') }} - {{ config('apps.niuren.boxcode.site_slogan', '全平台软件分发平台') }}</title>
    <meta name="description" content="{{ config('apps.niuren.boxcode.site_description', '盒码是全平台软件分发平台') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url()) }}">
    {{-- JSON-LD 结构化数据：WebSite + SearchAction --}}
    @include('niuren.boxcode::Home.partials.json-ld-search-action', [
        'searchUrl' => url(boxcode_url('/search'))
    ])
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
            --radius-xl: 24px;
            --radius-full: 999px;
            --ease: cubic-bezier(.25,.46,.45,.94);
            --ease-out: cubic-bezier(.16,1,.3,1);
            --dur: .28s;
            --max-width: 1200px;
            --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95); --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1);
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

        /* ========== 容器 ========== */
        .container {
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 20px;
        }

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

        /* ========== Hero 区 ========== */
        .hero {
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--primary-light) 50%, #ede9fe 100%);
            padding: 80px 0 64px; text-align: center;
        }
        .hero-title {
            font-size: 34px; font-weight: 800; color: var(--text);
            letter-spacing: -.5px; margin-bottom: 12px;
        }
        .hero-subtitle {
            font-size: 16px; color: var(--text-third); margin-bottom: 32px;
        }
        .hero-search {
            display: flex; align-items: center; gap: 0;
            max-width: 560px; margin: 0 auto;
            background: var(--bg); border-radius: var(--radius-full);
            box-shadow: var(--shadow-md); overflow: hidden;
        }
        .hero-search input {
            flex: 1; border: none; outline: none;
            padding: 14px 24px; font-size: 15px; color: var(--text);
        }
        .hero-search input::placeholder { color: var(--text-light); }
        .hero-search button {
            border: none; background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--bg); padding: 14px 28px; font-size: 15px; font-weight: 600;
            white-space: nowrap; transition: opacity var(--dur);
        }
        .hero-search button:hover { opacity: .9; }

        /* ========== 平台入口区 ========== */
        .section { padding: 48px 0; }
        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px;
        }
        .section-title {
            font-size: 22px; font-weight: 700; color: var(--text);
            display: flex; align-items: center; gap: 10px;
        }
        .section-title i { color: var(--primary); font-size: 22px; }
        .section-more {
            font-size: 14px; color: var(--primary); font-weight: 500;
            display: flex; align-items: center; gap: 4px;
            transition: color var(--dur);
        }
        .section-more:hover { color: var(--primary-dark); }

        /* 平台卡片 */
        .platform-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .platform-card {
            display: flex; flex-direction: column; align-items: center; gap: 12px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 32px 20px;
            transition: transform var(--dur), box-shadow var(--dur);
            cursor: pointer;
        }
        .platform-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }
        .platform-card-icon {
            width: 56px; height: 56px; border-radius: var(--radius);
            background: linear-gradient(135deg, var(--primary-lighter), var(--primary-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: var(--primary);
        }
        .platform-card-name { font-size: 16px; font-weight: 600; color: var(--text); }
        .platform-card-count { font-size: 13px; color: var(--text-third); }

        /* 软件卡片网格 */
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

        /* ========== 两栏布局（推荐+排行榜） ========== */
        .two-col { display: grid; grid-template-columns: 1fr 320px; gap: 24px; }

        /* 排行榜 */
        .ranking-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px;
        }
        .ranking-card-title {
            font-size: 16px; font-weight: 700; color: var(--text);
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .ranking-card-title i { color: var(--accent); }
        .ranking-list { display: flex; flex-direction: column; }
        .ranking-item {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; border-bottom: 1px solid var(--border);
            transition: background var(--dur);
        }
        .ranking-item:last-child { border-bottom: none; }
        .ranking-item:hover { background: var(--primary-lighter); border-radius: var(--radius); padding-left: 8px; padding-right: 8px; }
        .ranking-num {
            width: 22px; height: 22px; border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: var(--text-third);
            flex-shrink: 0;
        }
        .ranking-item:nth-child(1) .ranking-num,
        .ranking-item:nth-child(2) .ranking-num,
        .ranking-item:nth-child(3) .ranking-num {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--bg);
        }
        .ranking-name {
            flex: 1; font-size: 14px; color: var(--text);
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .ranking-downloads { font-size: 12px; color: var(--text-third); white-space: nowrap; }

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

        /* 骨架屏 */
        .skeleton { border-radius: 6px; background: linear-gradient(90deg, var(--bg-muted) 25%, var(--border) 50%, var(--bg-muted) 75%); background-size: 200% 100%; animation: shimmer 1.4s ease infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

        /* 骨架屏卡片 */
        .skeleton-card { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px; }
        .skeleton-card .sk-icon { width: 48px; height: 48px; border-radius: var(--radius); margin-right: 12px; }
        .skeleton-card .sk-line { height: 14px; margin-bottom: 8px; }
        .skeleton-card .sk-line.short { width: 60%; }
        .skeleton-card .sk-line.thin { height: 12px; }
        .skeleton-card .sk-meta { display: flex; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--border); margin-top: 12px; }
        .skeleton-card .sk-meta-item { width: 60px; height: 12px; }

        /* Toast消息 */
        .toast {
            position: fixed; top: 80px; left: 50%; transform: translateX(-50%);
            padding: 10px 24px; border-radius: var(--radius); font-size: 14px;
            z-index: 9999; display: none; animation: toastIn .3s var(--ease-out);
            box-shadow: var(--shadow-md); white-space: nowrap;
        }
        @keyframes toastIn { from { opacity: 0; transform: translateX(-50%) translateY(-10px); } to { opacity: 1; transform: translateX(-50%) translateY(0); } }
        .toast.success { background: var(--success-light); color: var(--success); border: 1px solid var(--success); }
        .toast.error { background: var(--danger-light); color: var(--danger); border: 1px solid var(--danger); }
        .toast.warning { background: var(--warning-light); color: #b45309; border: 1px solid var(--warning); }

        /* 重试按钮 */
        .retry-btn { display: inline-block; margin-top: 12px; padding: 8px 20px; border-radius: var(--radius-full); background: var(--primary); color: var(--bg); font-size: 13px; border: none; cursor: pointer; }
        .retry-btn:hover { background: var(--primary-dark); }

        /* 空状态 */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 48px; color: var(--text-light); display: block; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; color: var(--text-third); }

        /* ========== 响应式 ========== */
        @media (max-width: 1024px) {
            .platform-grid { grid-template-columns: repeat(2, 1fr); }
            .software-grid { grid-template-columns: repeat(2, 1fr); }
            .two-col { grid-template-columns: 1fr; }
            .ranking-card { order: -1; }
        }
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .hero { padding: 56px 0 40px; }
            .hero-title { font-size: 26px; }
            .hero-subtitle { font-size: 14px; }
            .hero-search input { padding: 12px 16px; }
            .hero-search button { padding: 12px 20px; font-size: 14px; }
            .software-grid { grid-template-columns: 1fr; }
            .platform-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .platform-card { padding: 24px 16px; }
            .header-nav { display: none; }
            .section-title { font-size: 18px; }
            .footer { padding: 32px 0 20px; }
        }
        @media (max-width: 480px) {
            .hero-title { font-size: 22px; }
            .platform-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .hero-search { flex-direction: column; border-radius: var(--radius); }
            .hero-search input { width: 100%; border-radius: var(--radius) var(--radius) 0 0; }
            .hero-search button { width: 100%; border-radius: 0 0 var(--radius) var(--radius); }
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
        {{-- Hero 区 --}}
        <section class="hero">
            <div class="container">
                <h1 class="hero-title">{{ config('apps.niuren.boxcode.site_name', '盒码') }}</h1>
                <p class="hero-subtitle">{{ config('apps.niuren.boxcode.site_slogan', '全平台软件分发平台') }}</p>
                <form class="hero-search" action="{{ boxcode_url('/search') }}" method="GET">
                    <input type="text" name="q" placeholder="输入软件名、关键词搜索..." aria-label="搜索软件">
                    <button type="submit"><i class="fa fa-search"></i> 搜索</button>
                </form>
            </div>
        </section>

        {{-- 平台入口区 --}}
        <section class="section">
            <div class="container">
                <div class="platform-grid">
                    <a href="{{ boxcode_url('/pc') }}" class="platform-card">
                        <div class="platform-card-icon"><i class="fa fa-desktop"></i></div>
                        <div class="platform-card-name">PC端软件</div>
                        <div class="platform-card-count">Windows / Mac / Linux</div>
                    </a>
                    <a href="{{ boxcode_url('/mobile') }}" class="platform-card">
                        <div class="platform-card-icon"><i class="fa fa-mobile"></i></div>
                        <div class="platform-card-name">移动端软件</div>
                        <div class="platform-card-count">Android / iOS</div>
                    </a>
                    <a href="{{ boxcode_url('/web') }}" class="platform-card">
                        <div class="platform-card-icon"><i class="fa fa-globe"></i></div>
                        <div class="platform-card-name">Web类工具</div>
                        <div class="platform-card-count">在线工具 / Web应用</div>
                    </a>
                    <a href="{{ boxcode_url('/other') }}" class="platform-card">
                        <div class="platform-card-icon"><i class="fa fa-ellipsis-h"></i></div>
                        <div class="platform-card-name">其他平台</div>
                        <div class="platform-card-count">更多精选软件</div>
                    </a>
                </div>
            </div>
        </section>

        {{-- 推荐软件区 --}}
        <section class="section" style="padding-top: 0;">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title"><i class="fa fa-star"></i> 推荐软件</h2>
                    <a href="{{ boxcode_url('/search') }}?order_by=rating" class="section-more">查看全部 <i class="fa fa-arrow-right"></i></a>
                </div>
                <div class="software-grid" id="featuredGrid">
                    @if($featured->isNotEmpty())
                        @foreach($featured as $item)
                        <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="software-card">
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
                    @else
                        <div class="empty-state" style="grid-column: 1 / -1;">
                            <i class="fa fa-inbox"></i>
                            <p>暂无推荐软件</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- 最新收录区 + 热门下载区 --}}
        <section class="section" style="padding-top: 0; background: var(--bg);">
            <div class="container">
                <div class="two-col">
                    {{-- 最新收录 --}}
                    <div>
                        <div class="section-header">
                            <h2 class="section-title"><i class="fa fa-clock-o"></i> 最新收录</h2>
                            <a href="{{ boxcode_url('/search') }}?order_by=latest" class="section-more">更多 <i class="fa fa-arrow-right"></i></a>
                        </div>
                        <div class="software-grid" id="latestGrid">
                            @if($latest->isNotEmpty())
                                @foreach($latest->take(6) as $item)
                                <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="software-card">
                                    @if($item->is_featured)
                                        <span class="software-card-badge">最新</span>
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
                            @else
                                <div class="empty-state" style="grid-column: 1 / -1;">
                                    <i class="fa fa-inbox"></i>
                                    <p>暂无最新软件</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- 热门下载排行 --}}
                    <aside>
                        <div class="ranking-card">
                            <h3 class="ranking-card-title"><i class="fa fa-fire"></i> 热门下载 TOP10</h3>
                            <div class="ranking-list" id="popularRanking">
                                @if($popular->isNotEmpty())
                                    @foreach($popular->take(10) as $index => $item)
                                    <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="ranking-item">
                                        <span class="ranking-num">{{ $index + 1 }}</span>
                                        <span class="ranking-name">{{ $item->name }}</span>
                                        <span class="ranking-downloads">{{ number_format($item->download_count) }}</span>
                                    </a>
                                    @endforeach
                                @else
                                    <div class="empty-state" style="padding: 30px 0;">
                                        <i class="fa fa-inbox" style="font-size:32px;"></i>
                                        <p style="font-size:13px;">暂无数据</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </aside>
                </div>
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
                <a href="{{ boxcode_url('/legal/terms') }}">用户协议</a>
                <a href="{{ boxcode_url('/legal/privacy') }}">隐私政策</a>
                <a href="{{ boxcode_url('/legal/disclaimer') }}">免责声明</a>
                <a href="{{ boxcode_url('/legal/dmca') }}">DMCA指引</a>
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} {{ config('apps.niuren.boxcode.site_name', '盒码') }}. All rights reserved.</p>
        </div>
    </footer>

    {{-- Toast消息 --}}
    <div class="toast" id="toast"></div>

    <script>
    (function(){
        var apiBase = '/api/niuren/boxcode/v1';
        var homeBase = @json(boxcode_url());
        var isLoading = {}; // 防重复加载标记

        // Toast通知
        function showToast(msg, type) {
            var el = document.getElementById('toast');
            el.textContent = msg;
            el.className = 'toast ' + (type || 'success');
            el.style.display = 'block';
            clearTimeout(el._timer);
            el._timer = setTimeout(function(){ el.style.display = 'none'; }, 3000);
        }

        // 格式化数字
        function formatNum(n) {
            if (n >= 10000) return (n / 10000).toFixed(1) + '万';
            if (n >= 1000) return (n / 1000).toFixed(1) + 'k';
            return String(n);
        }

        // 生成星级HTML
        function starHtml(avg) {
            var r = Math.round(avg), h = '';
            for (var i = 1; i <= 5; i++) {
                h += '<i class="fa ' + (i <= r ? 'fa-star' : 'fa-star-o') + '"></i>';
            }
            return h;
        }

        // 骨架屏 - 软件卡片
        function renderSkeletonCard() {
            return '<div class="skeleton-card">' +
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

        // 骨架屏 - 排行列表项
        function renderSkeletonRanking(i) {
            return '<div class="ranking-item">' +
                '<span class="ranking-num skeleton" style="width:22px;height:22px;"></span>' +
                '<span class="skeleton" style="flex:1;height:14px;"></span>' +
                '<span class="skeleton" style="width:40px;height:12px;"></span>' +
            '</div>';
        }

        // 渲染软件卡片
        function renderCard(item) {
            var iconHtml = item.icon
                ? '<img src="' + item.icon + '" alt="' + item.name + '" loading="lazy">'
                : '<i class="fa fa-cube"></i>';
            return '<a href="' + homeBase + '/software/' + item.slug + '" class="software-card">' +
                '<div class="software-card-header">' +
                    '<div class="software-card-icon">' + iconHtml + '</div>' +
                    '<div>' +
                        '<div class="software-card-name">' + item.name + '</div>' +
                        '<div class="software-card-category"></div>' +
                    '</div>' +
                '</div>' +
                '<div class="software-card-summary">' + (item.summary || '暂无简介') + '</div>' +
                '<div class="software-card-meta">' +
                    '<div class="software-card-rating">' + starHtml(item.rating_avg) + ' <span>' + (item.rating_avg || 0).toFixed(1) + '</span></div>' +
                    '<div class="software-card-downloads"><i class="fa fa-download"></i> ' + formatNum(item.download_count) + '</div>' +
                '</div>' +
            '</a>';
        }

        // 错误重试渲染
        function renderError(key, retryFn) {
            return '<div class="empty-state">' +
                '<i class="fa fa-exclamation-circle" style="color:var(--danger);"></i>' +
                '<p>加载失败</p>' +
                '<button class="retry-btn" onclick="' + retryFn + '"><i class="fa fa-refresh"></i> 重试</button>' +
            '</div>';
        }

        // AJAX加载器（带骨架屏和重试）
        function loadAjax(url, containerId, renderFn, skeletonFn, count, retryFn) {
            if (isLoading[containerId]) return;
            isLoading[containerId] = true;
            var grid = document.getElementById(containerId);

            // 先渲染骨架屏
            if (skeletonFn) {
                var skHtml = '';
                for (var i = 0; i < (count || 6); i++) { skHtml += skeletonFn(i); }
                grid.innerHTML = skHtml;
            }

            fetch(url)
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading[containerId] = false;
                    if (res.code === 0 && res.data && res.data.length) {
                        grid.innerHTML = renderFn(res.data);
                    }
                }).catch(function(){
                    isLoading[containerId] = false;
                    grid.innerHTML = renderError(containerId, retryFn);
                });
        }

        // 搜索表单前端校验
        function validateSearch(form, inputEl) {
            var val = inputEl.value.trim();
            if (!val) {
                showToast('请输入搜索关键词', 'warning');
                return false;
            }
            if (val.length < 2) {
                showToast('搜索关键词至少2个字符', 'warning');
                return false;
            }
            return true;
        }

        // 绑定搜索表单校验
        var heroSearchForm = document.querySelector('.hero-search');
        var heroSearchInput = heroSearchForm ? heroSearchForm.querySelector('input') : null;
        if (heroSearchForm && heroSearchInput) {
            heroSearchForm.addEventListener('submit', function(e){
                if (!validateSearch(heroSearchForm, heroSearchInput)) {
                    e.preventDefault();
                }
            });
        }

        var headerSearchForm = document.querySelector('.header-search');
        var headerSearchInput = headerSearchForm ? headerSearchForm.querySelector('input') : null;
        if (headerSearchForm && headerSearchInput) {
            headerSearchForm.addEventListener('submit', function(e){
                if (!validateSearch(headerSearchForm, headerSearchInput)) {
                    e.preventDefault();
                }
            });
        }

        // 如果服务端已渲染数据则跳过AJAX（减少请求）
        @if($featured->isEmpty())
        loadAjax(apiBase + '/index/featured', 'featuredGrid',
            function(data){ return data.slice(0, 6).map(renderCard).join(''); },
            renderSkeletonCard, 6,
            "loadAjax('" + apiBase + "/index/featured','featuredGrid',function(data){return data.slice(0,6).map(renderCard).join('');},renderSkeletonCard,6,'loadAjax(\\'' + apiBase + '/index/featured\\',\\'featuredGrid\\',function(data){return data.slice(0,6).map(renderCard).join('');},renderSkeletonCard,6)')"
        );
        @endif

        @if($latest->isEmpty())
        loadAjax(apiBase + '/index/latest', 'latestGrid',
            function(data){
                return data.slice(0, 6).map(function(item){
                    return '<a href="' + homeBase + '/software/' + item.slug + '" class="software-card">' +
                        (item.is_featured ? '<span class="software-card-badge">最新</span>' : '') +
                        renderCard(item).replace(/^<a[^>]*>/, '').replace(/<\/a>$/, '');
                }).join('');
            },
            renderSkeletonCard, 6,
            '_retryLatest()'
        );
        // 定义latest重试函数
        window._retryLatest = function() {
            var grid = document.getElementById('latestGrid');
            var skHtml = '';
            for (var i = 0; i < 6; i++) { skHtml += renderSkeletonCard(); }
            grid.innerHTML = skHtml;
            fetch(apiBase + '/index/latest')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data && res.data.length) {
                        grid.innerHTML = res.data.slice(0, 6).map(function(item){
                            return '<a href="' + homeBase + '/software/' + item.slug + '" class="software-card">' +
                                (item.is_featured ? '<span class="software-card-badge">最新</span>' : '') +
                                '<div class="software-card-header">' +
                                    '<div class="software-card-icon">' + (item.icon ? '<img src="' + item.icon + '" alt="' + item.name + '" loading="lazy">' : '<i class="fa fa-cube"></i>') + '</div>' +
                                    '<div><div class="software-card-name">' + item.name + '</div></div>' +
                                '</div>' +
                                '<div class="software-card-summary">' + (item.summary || '暂无简介') + '</div>' +
                                '<div class="software-card-meta">' +
                                    '<div class="software-card-rating">' + starHtml(item.rating_avg) + ' <span>' + (item.rating_avg || 0).toFixed(1) + '</span></div>' +
                                    '<div class="software-card-downloads"><i class="fa fa-download"></i> ' + formatNum(item.download_count) + '</div>' +
                                '</div>' +
                            '</a>';
                        }).join('');
                    }
                }).catch(function(){
                    grid.innerHTML = renderError('latestGrid', '_retryLatest()');
                });
        };
        @endif

        @if($popular->isEmpty())
        loadAjax(apiBase + '/index/popular', 'popularRanking',
            function(data){
                return data.slice(0, 10).map(function(item, i){
                    return '<a href="' + homeBase + '/software/' + item.slug + '" class="ranking-item">' +
                        '<span class="ranking-num">' + (i + 1) + '</span>' +
                        '<span class="ranking-name">' + item.name + '</span>' +
                        '<span class="ranking-downloads">' + formatNum(item.download_count) + '</span>' +
                    '</a>';
                }).join('');
            },
            function(i){ return renderSkeletonRanking(i); }, 5,
            '_retryPopular()'
        );
        // 定义popular重试函数
        window._retryPopular = function() {
            var list = document.getElementById('popularRanking');
            var skHtml = '';
            for (var i = 0; i < 5; i++) { skHtml += renderSkeletonRanking(i); }
            list.innerHTML = skHtml;
            fetch(apiBase + '/index/popular')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data && res.data.length) {
                        list.innerHTML = res.data.slice(0, 10).map(function(item, i){
                            return '<a href="' + homeBase + '/software/' + item.slug + '" class="ranking-item">' +
                                '<span class="ranking-num">' + (i + 1) + '</span>' +
                                '<span class="ranking-name">' + item.name + '</span>' +
                                '<span class="ranking-downloads">' + formatNum(item.download_count) + '</span>' +
                            '</a>';
                        }).join('');
                    }
                }).catch(function(){
                    list.innerHTML = renderError('popularRanking', '_retryPopular()');
                });
        };
        @endif
    })();
    </script>
    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>