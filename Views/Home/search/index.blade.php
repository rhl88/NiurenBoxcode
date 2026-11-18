<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>搜索结果{{ $keyword ? '：' . $keyword : '' }} - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="搜索{{ $keyword ?: '' }}软件结果">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/search')) }}">
    {{-- JSON-LD 结构化数据：WebSite + SearchAction --}}
    @include('niuren.boxcode::Home.partials.json-ld-search-action', [
        'searchUrl' => url(boxcode_url('/search'))
    ])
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
            --bg-alpha: rgba(255,255,255,.95); --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1);
            --shadow: 0 1px 2px rgba(15,23,42,.04), 0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06), 0 6px 16px rgba(15,23,42,.08);
            --shadow-lg: 0 8px 20px rgba(15,23,42,.08), 0 20px 40px rgba(15,23,42,.08);
            --shadow-brand: 0 6px 18px rgba(37,99,235,.22);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --ease: cubic-bezier(.25,.46,.45,.94); --ease-out: cubic-bezier(.16,1,.3,1); --dur: .28s;
            --max-width: 1200px; --header-height: 64px;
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

        .search-hero { background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--primary-light) 100%); padding: 36px 0 28px; }
        .search-hero-title { font-size: 22px; font-weight: 700; color: var(--primary-deep); text-align: center; margin-bottom: 16px; }
        .search-hero-form { display: flex; align-items: center; gap: 0; max-width: 600px; margin: 0 auto; background: var(--bg); border-radius: var(--radius-full); box-shadow: var(--shadow-md); overflow: hidden; }
        .search-hero-form input { flex: 1; border: none; outline: none; padding: 14px 24px; font-size: 15px; color: var(--text); }
        .search-hero-form input::placeholder { color: var(--text-light); }
        .search-hero-form button { border: none; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: var(--bg); padding: 14px 28px; font-size: 15px; font-weight: 600; white-space: nowrap; transition: opacity var(--dur); }
        .search-hero-form button:hover { opacity: .9; }

        .section { padding: 24px 0; }

        .result-bar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .result-info { font-size: 14px; color: var(--text-secondary); }
        .result-info strong { color: var(--primary); }
        .result-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .filter-btn { padding: 6px 14px; border-radius: var(--radius-full); font-size: 13px; color: var(--text-secondary); border: 1px solid var(--border); background: var(--bg); transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur); cursor: pointer; white-space: nowrap; }
        .filter-btn:hover { border-color: var(--primary); color: var(--primary); }
        .filter-btn.active { background: var(--primary); color: var(--bg); border-color: var(--primary); }

        .result-list { display: flex; flex-direction: column; gap: 16px; }
        .result-item { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px; display: flex; gap: 16px; transition: transform var(--dur), box-shadow var(--dur); }
        .result-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); border-color: var(--primary-light); }
        .result-item-icon { width: 56px; height: 56px; border-radius: var(--radius); background: var(--bg-muted); flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .result-item-icon img { width: 100%; height: 100%; object-fit: cover; }
        .result-item-icon i { font-size: 28px; color: var(--primary); }
        .result-item-body { flex: 1; min-width: 0; }
        .result-item-name { font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .result-item-name em { color: var(--danger); font-style: normal; }
        .result-item-summary { font-size: 13px; color: var(--text-secondary); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .result-item-summary em { color: var(--danger); font-style: normal; }
        .result-item-meta { display: flex; align-items: center; gap: 16px; margin-top: 8px; font-size: 12px; color: var(--text-third); flex-wrap: wrap; }
        .result-item-meta span { display: flex; align-items: center; gap: 4px; }
        .result-item-tags { display: flex; gap: 6px; margin-top: 6px; flex-wrap: wrap; }
        .result-item-tags .tag { padding: 1px 8px; border-radius: 4px; font-size: 11px; font-weight: 500; }
        .result-item-tags .tag.platform { background: var(--primary-light); color: var(--primary); }
        .result-item-tags .tag.source { background: var(--success-light); color: var(--success); }

        .software-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .software-card { background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px; transition: transform var(--dur), box-shadow var(--dur); position: relative; overflow: hidden; }
        .software-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); border-color: var(--primary-light); }
        .software-card-badge { position: absolute; top: 0; right: 0; background: var(--accent); color: var(--bg); font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 0 0 0 var(--radius); }
        .software-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .software-card-icon { width: 48px; height: 48px; border-radius: var(--radius); background: var(--bg-muted); display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; }
        .software-card-icon img { width: 100%; height: 100%; object-fit: cover; }
        .software-card-icon i { font-size: 24px; color: var(--primary); }
        .software-card-name { font-size: 15px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .software-card-category { font-size: 12px; color: var(--text-third); }
        .software-card-summary { font-size: 13px; color: var(--text-secondary); line-height: 1.5; margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 39px; }
        .software-card-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 10px; min-height: 22px; }
        .software-card-tags .tag { padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 500; }
        .software-card-tags .tag.platform { background: var(--primary-light); color: var(--primary); }
        .software-card-tags .tag.source { background: var(--success-light); color: var(--success); }
        .software-card-tags .tag.license { background: var(--warning-light); color: var(--warning); }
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
        .empty-state .suggestions { font-size: 13px; color: var(--text-third); margin-top: 8px; }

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
            .search-hero { padding: 24px 0 20px; }
            .search-hero-form { max-width: 100%; }
            .search-hero-form input { padding: 12px 16px; font-size: 14px; }
            .search-hero-form button { padding: 12px 20px; font-size: 14px; }
            .result-bar { flex-direction: column; align-items: flex-start; }
            .result-item { flex-direction: column; }
            .header-nav { display: none; }
        }
        @media (max-width: 480px) {
            .search-hero-form { flex-direction: column; border-radius: var(--radius); }
            .search-hero-form input { width: 100%; border-radius: var(--radius) var(--radius) 0 0; }
            .search-hero-form button { width: 100%; border-radius: 0 0 var(--radius) var(--radius); }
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
    @include('niuren.boxcode::Home.partials.header', ['headerSearchKeyword' => $keyword])

    <main id="main-content" class="main-content">
        <div class="breadcrumb-bar">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ boxcode_url() }}"><i class="fa fa-home"></i> 首页</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>搜索{{ $keyword ? '：' . $keyword : '' }}</span>
                </div>
            </div>
        </div>

        <section class="search-hero">
            <div class="container">
                <h1 class="search-hero-title">{{ $keyword ? '搜索：' . $keyword : '搜索软件' }}</h1>
                <form class="search-hero-form" action="{{ boxcode_url('/search') }}" method="GET" id="searchForm">
                    <input type="text" name="q" placeholder="输入软件名、关键词搜索..." aria-label="搜索软件" value="{{ $keyword }}" id="searchKeyword">
                    <button type="submit"><i class="fa fa-search"></i> 搜索</button>
                </form>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="result-bar">
                    <div class="result-info">
                        @if($keyword !== '')
                            <i class="fa fa-search"></i> 搜索 "<strong>{{ $keyword }}</strong>" 找到 <strong>{{ $list->total() }}</strong> 个结果
                        @else
                            <i class="fa fa-list"></i> 全部软件共 <strong>{{ $list->total() }}</strong> 个
                        @endif
                    </div>
                    <div class="result-filters" id="filterBar">
                        <span style="font-size:13px;color:var(--text-light);">平台：</span>
                        <a href="?q={{ $keyword }}&order_by={{ $orderBy }}" class="filter-btn {{ empty($platform) ? 'active' : '' }}">全部</a>
                        <a href="?q={{ $keyword }}&platform=pc&order_by={{ $orderBy }}" class="filter-btn {{ $platform === 'pc' ? 'active' : '' }}"><i class="fa fa-desktop"></i> PC</a>
                        <a href="?q={{ $keyword }}&platform=mobile&order_by={{ $orderBy }}" class="filter-btn {{ $platform === 'mobile' ? 'active' : '' }}"><i class="fa fa-mobile"></i> 移动端</a>
                        <a href="?q={{ $keyword }}&platform=web&order_by={{ $orderBy }}" class="filter-btn {{ $platform === 'web' ? 'active' : '' }}"><i class="fa fa-globe"></i> Web</a>
                        <a href="?q={{ $keyword }}&platform=other&order_by={{ $orderBy }}" class="filter-btn {{ $platform === 'other' ? 'active' : '' }}"><i class="fa fa-ellipsis-h"></i> 其他</a>
                        @if(count($licenseOptions) > 0)
                        <span style="font-size:13px;color:var(--text-light);margin-left:8px;">协议：</span>
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&order_by={{ $orderBy }}" class="filter-btn {{ empty($license) ? 'active' : '' }}">全部</a>
                        @foreach($licenseOptions as $lic)
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&order_by={{ $orderBy }}&license={{ $lic }}" class="filter-btn {{ $license === $lic ? 'active' : '' }}">{{ $lic }}</a>
                        @endforeach
                        @endif
                        <span style="font-size:13px;color:var(--text-light);margin-left:8px;">排序：</span>
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&license={{ $license }}&order_by=default" class="filter-btn {{ $orderBy === 'default' ? 'active' : '' }}">综合</a>
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&license={{ $license }}&order_by=latest" class="filter-btn {{ $orderBy === 'latest' ? 'active' : '' }}">最新</a>
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&license={{ $license }}&order_by=downloads" class="filter-btn {{ $orderBy === 'downloads' ? 'active' : '' }}">最多下载</a>
                        <a href="?q={{ $keyword }}&platform={{ $platform }}&license={{ $license }}&order_by=rating" class="filter-btn {{ $orderBy === 'rating' ? 'active' : '' }}">最高评分</a>
                    </div>
                </div>

                @if($list->isNotEmpty())
                <div class="software-grid">
                    @foreach($list as $item)
                    <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="software-card">
                        @if($item->is_featured)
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
                                <div class="software-card-name">
                                    @if($keyword !== '')
                                        {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/iu', '<em>$1</em>', e($item->name)) !!}
                                    @else
                                        {{ $item->name }}
                                    @endif
                                </div>
                                <div class="software-card-category">
                                    {{ $item->category->name ?? '' }}
                                    @if($item->developer)
                                        · {{ $item->developer->name }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="software-card-summary">
                            @if($keyword !== '' && $item->summary)
                                {!! preg_replace('/(' . preg_quote($keyword, '/') . ')/iu', '<em>$1</em>', e($item->summary)) !!}
                            @else
                                {{ $item->summary ?: '暂无简介' }}
                            @endif
                        </div>
                        <div class="software-card-tags">
                            @if($item->has_source_code)
                                <span class="tag source"><i class="fa fa-code"></i> 含源码</span>
                                @if($item->open_source_license)
                                    <span class="tag license">{{ $item->open_source_license }}</span>
                                @endif
                            @endif
                            @foreach($item->tags->take(3) as $tag)
                                <span class="tag platform">{{ $tag->tag_name }}</span>
                            @endforeach
                        </div>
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
                    <i class="fa fa-search"></i>
                    <p>没有找到相关软件</p>
                    <p class="suggestions">建议：换一个关键词试试，或浏览 <a href="{{ boxcode_url('/pc') }}" style="color:var(--primary);">PC端</a>、<a href="{{ boxcode_url('/mobile') }}" style="color:var(--primary);">移动端</a> 分类</p>
                </div>
                @endif

                @if($list->hasPages())
                <div class="pagination-bar">
                    <span>共 {{ $list->total() }} 个结果</span>
                    @if($list->onFirstPage())
                        <span class="disabled"><i class="fa fa-angle-left"></i></span>
                    @else
                        <a href="{{ $list->previousPageUrl() }}"><i class="fa fa-angle-left"></i></a>
                    @endif
                    @foreach($list->links()->elements[0] ?? [] as $page => $url)
                        @if($page == $list->currentPage())
                            <span class="active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="第{{ $page }}页">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($list->hasMorePages())
                        <a href="{{ $list->nextPageUrl() }}"><i class="fa fa-angle-right"></i></a>
                    @else
                        <span class="disabled"><i class="fa fa-angle-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </section>
    </main>

    {{-- Toast消息 --}}
    <div class="toast" id="toast"></div>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-links">
                <a href="{{ boxcode_url('/pc') }}">PC端软件</a>
                <a href="{{ boxcode_url('/mobile') }}">移动端软件</a>
                <a href="{{ boxcode_url('/web') }}">Web类工具</a>
                <a href="{{ boxcode_url('/other') }}">其他平台</a>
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
        // Toast通知
        function showToast(msg, type) {
            var el = document.getElementById('toast');
            el.textContent = msg;
            el.className = 'toast ' + (type || 'success');
            el.style.display = 'block';
            clearTimeout(el._timer);
            el._timer = setTimeout(function(){ el.style.display = 'none'; }, 3000);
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

        // 绑定搜索Hero表单校验
        var searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e){
                var input = document.getElementById('searchKeyword');
                if (!validateSearch(searchForm, input)) {
                    e.preventDefault();
                }
            });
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
    })();
    </script>
    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>