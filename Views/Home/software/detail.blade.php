@php
    // 平台中文名映射：分类表无 platform_name 字段，title/meta/面包屑统一取此映射，
    // 避免直接引用 $software->category->platform_name 得到空值或英文标识。
    $platformLabels = [
        'pc' => 'PC端软件', 'mobile' => '移动端软件',
        'web' => 'Web类工具', 'other' => '其他平台',
    ];
    $platformLabel = $platformLabels[$software->platform] ?? $software->platform;
@endphp
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $software->seo_title ?: ($software->name . ($software->currentVersion ? ' ' . $software->currentVersion->version_no : '') . ' 下载 - ' . $platformLabel . ' - ' . ($software->category->name ?? '软件') . ' - ' . config('apps.niuren.boxcode.site_name', '盒码')) }}</title>
    <meta name="description" content="{{ $software->seo_description ?: ($software->summary . ' ' . $software->name . '是一款' . $platformLabel . '分类下的' . ($software->category->name ?? '软件') . '，支持免费下载和使用。') }}">
    <meta name="keywords" content="{{ $software->seo_keywords ?: ($software->name . ',' . ($software->category->name ?? '') . ',' . $platformLabel . ',软件下载,免费下载') }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/software/' . $software->slug)) }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $software->seo_title ?: $software->name }}">
    <meta property="og:description" content="{{ $software->seo_description ?: $software->summary }}">
    <meta property="og:url" content="{{ url(boxcode_url('/software/' . $software->slug)) }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('apps.niuren.boxcode.site_name', '盒码') }}">
    @if($software->icon)
    <meta property="og:image" content="{{ str_starts_with($software->icon, 'http') ? $software->icon : url($software->icon) }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ $software->icon ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $software->seo_title ?: $software->name }}">
    <meta name="twitter:description" content="{{ $software->seo_description ?: $software->summary }}">
    @if($software->icon)
    <meta name="twitter:image" content="{{ str_starts_with($software->icon, 'http') ? $software->icon : url($software->icon) }}">
    @endif

    {{-- JSON-LD 结构化数据 --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "name": "{{ $software->name }}",
        "description": "{{ $software->seo_description ?: $software->summary }}",
        "operatingSystem": "{{ ['pc' => 'Windows, macOS, Linux', 'mobile' => 'Android, iOS', 'web' => 'Web', 'other' => 'Other'][$software->platform] ?? $software->platform }}",
        "applicationCategory": "{{ $software->category ? $software->category->name : 'Software' }}",
        @if($software->icon)
        "image": "{{ str_starts_with($software->icon, 'http') ? $software->icon : url($software->icon) }}",
        @endif
        "url": "{{ url(boxcode_url('/software/' . $software->slug)) }}",
        @if($software->developer)
        "author": {
            "@type": "Organization",
            "name": "{{ $software->developer->name }}",
            "url": "{{ url(boxcode_url('/developer/' . $software->developer->identifier)) }}"
        },
        @endif
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "CNY"
        }
        @if($software->rating_count > 0)
        ,
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "{{ $software->rating_avg }}",
            "ratingCount": "{{ $software->rating_count }}"
        }
        @endif
    }
    </script>

    {{-- JSON-LD BreadcrumbList --}}
    @php
        $breadcrumbItems = [
            ['name' => config('apps.niuren.boxcode.site_name', '盒码'), 'url' => url(boxcode_url())],
            ['name' => $platformLabel, 'url' => url(boxcode_url('/' . $software->platform))],
        ];
        if ($software->category) {
            $breadcrumbItems[] = ['name' => $software->category->name, 'url' => url(boxcode_url('/' . $software->platform . '/' . $software->category->slug))];
        }
        $breadcrumbItems[] = ['name' => $software->name, 'url' => url(boxcode_url('/software/' . $software->slug))];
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
            --bg-alpha: rgba(255,255,255,.95); --tag-license-bg: #e8eaf6; --tag-license-color: #3f51b5; --skeleton-shimmer: #e8ecf1; --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1);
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

        /* ========== 软件头部 ========== */
        .soft-hero {
            background: var(--bg); border-bottom: 1px solid var(--border);
            padding: 32px 0;
        }
        .soft-hero-inner {
            display: flex; gap: 24px; align-items: flex-start;
        }
        .soft-icon {
            width: 96px; height: 96px; border-radius: 20px;
            background: var(--bg-muted); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; border: 1px solid var(--border);
        }
        .soft-icon img { width: 100%; height: 100%; object-fit: cover; }
        .soft-icon i { font-size: 44px; color: var(--primary); }
        .soft-info { flex: 1; }
        .soft-name {
            font-size: 26px; font-weight: 800; color: var(--text);
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .soft-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
        .soft-tag {
            padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;
        }
        .tag-platform { background: var(--primary-light); color: var(--primary); }
        .tag-source { background: var(--success-light); color: var(--success); }
        .tag-version { background: var(--warning-light); color: var(--warning); }
        .tag-license { background: var(--tag-license-bg); color: var(--tag-license-color); }
        .soft-meta-row {
            display: flex; align-items: center; gap: 20px; margin-top: 12px;
            font-size: 13px; color: var(--text-third); flex-wrap: wrap;
        }
        .soft-meta-row span { display: flex; align-items: center; gap: 4px; }
        .soft-meta-row i { font-size: 13px; }
        .soft-summary {
            font-size: 15px; color: var(--text-secondary); margin-top: 12px;
            line-height: 1.6;
        }

        /* ========== 操作按钮 ========== */
        .soft-actions {
            display: flex; align-items: center; gap: 10px; margin-top: 16px;
            flex-wrap: wrap;
        }
        .btn-download {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 28px; border-radius: var(--radius-full);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--bg); font-size: 15px; font-weight: 600;
            border: none; box-shadow: var(--shadow-brand);
            transition: transform var(--dur), opacity var(--dur);
        }
        .btn-download:hover { transform: translateY(-1px); opacity: .9; }
        .btn-source {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 24px; border-radius: var(--radius-full);
            background: var(--bg); color: var(--success);
            font-size: 15px; font-weight: 600;
            border: 1px solid var(--success);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .btn-source:hover { background: var(--success); color: var(--bg); }
        .btn-fav {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 24px; border-radius: var(--radius-full);
            background: var(--bg); border: 1px solid var(--border);
            color: var(--text-secondary); font-size: 14px;
            cursor: pointer; transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .btn-fav:hover { border-color: var(--accent); color: var(--accent); }
        .btn-fav.favorited { background: var(--warning-light); border-color: var(--warning); color: var(--warning); }
        .btn-website {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 24px; border-radius: var(--radius-full);
            background: var(--bg); border: 1px solid var(--border);
            color: var(--text-secondary); font-size: 14px;
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .btn-website:hover { border-color: var(--primary); color: var(--primary); }

        /* ========== 详情主体两栏布局 ========== */
        .detail-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; padding: 32px 0; }

        /* ========== 详情面板 ========== */
        .detail-panel {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden;
        }
        .panel-tabs {
            display: flex; border-bottom: 1px solid var(--border);
        }
        .panel-tab {
            padding: 12px 20px; font-size: 14px; font-weight: 500;
            color: var(--text-secondary); cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .panel-tab:hover { color: var(--primary); }
        .panel-tab.active { color: var(--primary); border-bottom-color: var(--primary); }
        .panel-content { padding: 24px; }
        .panel-body {
            font-size: 14px; color: var(--text-secondary); line-height: 1.8;
        }
        .panel-body img { max-width: 100%; border-radius: var(--radius); margin: 8px 0; }
        .panel-body h2, .panel-body h3 { margin: 20px 0 10px; font-size: 16px; color: var(--text); }
        .panel-body p { margin-bottom: 10px; }

        /* 截图轮播 */
        .screenshot-list { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px; }
        .screenshot-item {
            flex-shrink: 0; width: 320px; border-radius: var(--radius);
            overflow: hidden; border: 1px solid var(--border); cursor: pointer;
            transition: transform var(--dur);
        }
        button.screenshot-item { padding: 0; background: none; font-family: inherit; color: inherit; text-align: inherit; }
        .screenshot-item:hover { transform: scale(1.02); }
        .screenshot-item img { width: 100%; }

        /* 版本列表 */
        .version-list { display: flex; flex-direction: column; }
        .version-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 0; border-bottom: 1px solid var(--border);
        }
        .version-item:last-child { border-bottom: none; }
        .version-info { display: flex; flex-direction: column; gap: 2px; }
        .version-no { font-size: 15px; font-weight: 600; color: var(--text); }
        .version-meta { font-size: 12px; color: var(--text-third); }
        .version-changelog { font-size: 13px; color: var(--text-secondary); margin-top: 4px; }
        .version-dl-btn {
            padding: 6px 16px; border-radius: var(--radius-full);
            font-size: 13px; font-weight: 500;
            background: var(--primary); color: #fff; border: none;
            transition: background var(--dur);
        }
        .version-dl-btn:hover { background: var(--primary-dark); }

        /* ========== 侧边栏 ========== */
        .sidebar-column { display: flex; flex-direction: column; gap: 20px; }
        .sidebar-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 20px;
        }
        .sidebar-card-title {
            font-size: 15px; font-weight: 700; color: var(--text);
            margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .sidebar-card-title i { color: var(--primary); }

        /* 基本信息列表 */
        .info-list { display: flex; flex-direction: column; gap: 12px; }
        .info-item { display: flex; align-items: flex-start; gap: 10px; }
        .info-item i { color: var(--text-light); font-size: 13px; width: 16px; text-align: center; margin-top: 2px; }
        .info-item-label { font-size: 13px; color: var(--text-light); width: 56px; flex-shrink: 0; }
        .info-item-value { font-size: 13px; color: var(--text-secondary); word-break: break-all; }

        /* 标签列表 */
        .tag-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .tag-link {
            padding: 4px 12px; border-radius: var(--radius-full);
            background: var(--bg-muted); font-size: 13px; color: var(--text-secondary);
            border: 1px solid var(--border); transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .tag-link:hover { border-color: var(--primary); color: var(--primary); }

        /* 开发者卡片 */
        .developer-mini {
            display: flex; align-items: center; gap: 12px;
        }
        .developer-mini-avatar {
            width: 44px; height: 44px; border-radius: var(--radius);
            background: var(--bg-muted); display: flex; align-items: center; justify-content: center;
            overflow: hidden; flex-shrink: 0;
        }
        .developer-mini-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .developer-mini-avatar i { font-size: 20px; color: var(--primary); }
        .developer-mini-name { font-size: 14px; font-weight: 600; color: var(--text); }
        .developer-mini-count { font-size: 12px; color: var(--text-third); }

        /* 相关推荐 */
        .related-list { display: flex; flex-direction: column; }
        .related-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 0; border-bottom: 1px solid var(--border);
        }
        .related-item:last-child { border-bottom: none; }
        .related-item-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--bg-muted); flex-shrink: 0; display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .related-item-icon img { width: 100%; height: 100%; object-fit: cover; }
        .related-item-icon i { font-size: 16px; color: var(--primary); }
        .related-item-name {
            flex: 1; font-size: 13px; color: var(--text);
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .related-item-downloads { font-size: 11px; color: var(--text-third); }

        /* 评分区域 */
        .rating-area { display: flex; align-items: center; gap: 10px; margin-top: 12px; }
        .rating-stars { display: flex; gap: 4px; cursor: pointer; }
        .rating-stars i { font-size: 20px; color: var(--text-light); transition: color var(--dur); }
        .rating-stars i:hover, .rating-stars i.active { color: var(--warning); }
        .rating-score { font-size: 20px; font-weight: 700; color: var(--warning); }
        .rating-count { font-size: 13px; color: var(--text-third); }

        /* 评论区 */
        .comment-list { display: flex; flex-direction: column; }
        .comment-item {
            padding: 16px 0; border-bottom: 1px solid var(--border);
        }
        .comment-item:last-child { border-bottom: none; }
        .comment-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .comment-user { font-size: 14px; font-weight: 600; color: var(--text); }
        .comment-time { font-size: 12px; color: var(--text-light); }
        .comment-body { font-size: 14px; color: var(--text-secondary); line-height: 1.6; }
        .comment-replies { padding-left: 20px; margin-top: 8px; border-left: 2px solid var(--border); }
        .comment-form { display: flex; gap: 10px; margin-top: 16px; }
        .comment-form textarea {
            flex: 1; border: 1px solid var(--border); border-radius: var(--radius);
            padding: 10px 14px; font-size: 14px; color: var(--text); resize: vertical;
            font-family: inherit; min-height: 60px; outline: none;
        }
        .comment-form textarea:focus { border-color: var(--primary); }
        .comment-form button {
            padding: 10px 20px; border-radius: var(--radius);
            background: var(--primary); color: #fff; border: none;
            font-size: 14px; font-weight: 500; transition: background var(--dur);
            align-self: flex-end; white-space: nowrap;
        }
        .comment-form button:hover { background: var(--primary-dark); }

        /* 空状态 */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state i { font-size: 40px; color: var(--text-light); display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; color: var(--text-third); }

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

        /* 提示消息 */
        @keyframes toastIn {
            from { opacity: 0; transform: translateX(-50%) translateY(-12px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateX(-50%) translateY(0); }
            to { opacity: 0; transform: translateX(-50%) translateY(-12px); }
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

        /* 骨架屏 */
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .skeleton-line {
            height: 14px; border-radius: 4px;
            background: linear-gradient(90deg, var(--bg-muted) 25%, var(--skeleton-shimmer) 50%, var(--bg-muted) 75%);
            background-size: 200% 100%; animation: shimmer 1.5s ease-in-out infinite;
        }
        .skeleton-line-sm { height: 12px; width: 60%; }
        .skeleton-version-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 0; border-bottom: 1px solid var(--border);
        }
        .skeleton-version-item:last-child { border-bottom: none; }
        .skeleton-version-left { flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .skeleton-version-btn { width: 72px; height: 32px; border-radius: var(--radius-full); background: linear-gradient(90deg, var(--bg-muted) 25%, var(--skeleton-shimmer) 50%, var(--bg-muted) 75%); background-size: 200% 100%; animation: shimmer 1.5s ease-in-out infinite; }

        /* 重试按钮 */
        .retry-area { text-align: center; padding: 40px 20px; }
        .retry-area i { font-size: 40px; color: var(--text-light); display: block; margin-bottom: 12px; }
        .retry-area p { font-size: 14px; color: var(--text-third); margin-bottom: 16px; }
        .retry-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 20px; border-radius: var(--radius-full);
            background: var(--primary); color: var(--bg); border: none;
            font-size: 14px; font-weight: 500; cursor: pointer;
            transition: background var(--dur);
        }
        .retry-btn:hover { background: var(--primary-dark); }

        /* ========== 响应式 ========== */
        @media (max-width: 1024px) {
            .detail-layout { grid-template-columns: 1fr 280px; }
        }
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .detail-layout { grid-template-columns: 1fr; }
            .soft-hero-inner { flex-direction: column; align-items: center; text-align: center; }
            .soft-icon { width: 80px; height: 80px; }
            .soft-name { font-size: 22px; justify-content: center; }
            .soft-summary { text-align: center; }
            .soft-meta-row { justify-content: center; }
            .soft-actions { justify-content: center; }
            .soft-tags { justify-content: center; }
            .sidebar-column { order: -1; }
            .header-nav { display: none; }
            .panel-tab { padding: 10px 14px; font-size: 13px; }
            .screenshot-item { width: 240px; }
        }
        @media (max-width: 480px) {
            .soft-icon { width: 64px; height: 64px; border-radius: 16px; }
            .soft-name { font-size: 20px; }
            .btn-download, .btn-source { padding: 10px 20px; font-size: 14px; }
            .soft-meta-row { gap: 12px; }
        }
        /* 无障碍 - 跳过导航 */
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .sr-only-focusable:focus{position:static;width:auto;height:auto;padding:8px 16px;margin:0;overflow:visible;clip:auto;white-space:normal;background:var(--primary);color:var(--bg);z-index:9999;border-radius:0 0 var(--radius) var(--radius);text-decoration:none;font-weight:500}
        @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}

        /* 下载前开源协议确认弹窗 */
        .license-modal-overlay {
            display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,.6); z-index: 9998;
            justify-content: center; align-items: center;
        }
        .license-modal-overlay.active { display: flex; }
        .license-modal {
            background: var(--bg); border-radius: 16px; padding: 32px;
            max-width: 480px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,.25);
            animation: modalIn .25s var(--ease-out);
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .license-modal-title {
            font-size: 18px; font-weight: 700; color: var(--text);
            margin-bottom: 8px; display: flex; align-items: center; gap: 10px;
        }
        .license-modal-title i { color: var(--primary); font-size: 22px; }
        .license-modal-body {
            font-size: 14px; color: var(--text-secondary); line-height: 1.7;
            margin-bottom: 20px;
        }
        .license-modal-body a { color: var(--primary); text-decoration: underline; }
        .license-modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
        .license-modal-actions .btn-cancel {
            padding: 10px 24px; border-radius: var(--radius-full); font-size: 14px;
            background: var(--bg-muted); color: var(--text-secondary);
            border: 1px solid var(--border); cursor: pointer;
        }
        .license-modal-actions .btn-confirm {
            padding: 10px 24px; border-radius: var(--radius-full); font-size: 14px;
            background: var(--primary); color: #fff; border: none; cursor: pointer;
            font-weight: 500;
        }
        .license-modal-actions .btn-confirm:hover { opacity: .9; }
        .hash-code { font-family:monospace;font-size:11px;color:var(--text-secondary-tint);background:var(--bg-tertiary);padding:2px 6px;border-radius:4px;transition:color .2s,background-color .2s; }
        .hash-code:hover { color:var(--primary);background:var(--primary-light); }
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
                    {{-- $platformLabel 已在文件顶部统一定义 --}}
                    <a href="{{ boxcode_url('/' . $software->platform) }}">{{ $platformLabel }}</a>
                    @if($software->category)
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <a href="{{ boxcode_url('/' . $software->platform . '/' . $software->category->slug) }}">{{ $software->category->name }}</a>
                    @endif
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>{{ $software->name }}</span>
                </div>
            </div>
        </div>

        {{-- 软件头部信息 --}}
        <section class="soft-hero">
            <div class="container">
                <div class="soft-hero-inner">
                    <div class="soft-icon">
                        @if($software->icon)
                            <img src="{{ $software->icon }}" alt="{{ $software->name }}" loading="lazy">
                        @else
                            <i class="fa fa-cube"></i>
                        @endif
                    </div>
                    <div class="soft-info">
                        <h1 class="soft-name">
                            {{ $software->name }}
                            <div class="soft-tags">
                                <span class="soft-tag tag-platform">
                                    <i class="fa fa-{{ ['pc'=>'desktop','mobile'=>'mobile','web'=>'globe','other'=>'ellipsis-h'][$software->platform] ?? 'cube' }}"></i>
                                    {{ $platformLabel }}
                                </span>
                                @if($software->has_source_code)
                                <span class="soft-tag tag-source"><i class="fa fa-code"></i> 开源</span>
                                @endif
                                @if($software->currentVersion)
                                <span class="soft-tag tag-version"><i class="fa fa-tag"></i> v{{ $software->currentVersion->version_no }}</span>
                                @endif
                                @if($software->open_source_license)
                                <span class="soft-tag tag-license"><i class="fa fa-balance-scale"></i> {{ $software->open_source_license }}</span>
                                @endif
                            </div>
                        </h1>
                        @if($software->summary)
                        <p class="soft-summary">{{ $software->summary }}</p>
                        @endif
                        <div class="soft-meta-row">
                            <span><i class="fa fa-star" style="color:var(--warning);"></i> {{ number_format($software->rating_avg, 1) }} ({{ $software->rating_count }}人评分)</span>
                            <span><i class="fa fa-download"></i> {{ number_format($software->download_count) }} 次下载</span>
                            <span><i class="fa fa-eye"></i> {{ number_format($software->view_count) }} 次浏览</span>
                            <span><i class="fa fa-heart"></i> {{ number_format($software->favorite_count) }} 人收藏</span>
                            @if($software->dev_language)
                            <span><i class="fa fa-code"></i> {{ $software->dev_language }}</span>
                            @endif
                        </div>
                        <div class="soft-actions">
                            <button class="btn-download" id="downloadBtn" onclick="handleDownload()">
                                <i class="fa fa-download"></i> 下载软件
                            </button>
                            @if($software->has_source_code)
                            <a href="{{ boxcode_url('/software/' . $software->slug . '/source') }}" class="btn-source">
                                <i class="fa fa-code"></i> 查看源码
                            </a>
                            @endif
                            @if($software->website)
                            <a href="{{ $software->website }}" target="_blank" rel="nofollow noopener" class="btn-website">
                                <i class="fa fa-external-link"></i> 官网
                            </a>
                            @endif
                            <button class="btn-fav {{ $isFavorited ? 'favorited' : '' }}" id="favBtn" onclick="handleFavorite()">
                                <i class="fa {{ $isFavorited ? 'fa-heart' : 'fa-heart-o' }}"></i>
                                <span id="favText">{{ $isFavorited ? '已收藏' : '收藏' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 详情主体 --}}
        <section class="container">
            <div class="detail-layout">
                {{-- 左侧详情面板 --}}
                <div>
                    <div class="detail-panel">
                        <div class="panel-tabs">
                            <span class="panel-tab active" data-tab="description" onclick="switchTab('description')">
                                <i class="fa fa-file-text-o"></i> 详细介绍
                            </span>
                            <span class="panel-tab" data-tab="screenshots" onclick="switchTab('screenshots')">
                                <i class="fa fa-image"></i> 截图
                                @if($software->screenshots->isNotEmpty())
                                    ({{ $software->screenshots->count() }})
                                @endif
                            </span>
                            <span class="panel-tab" data-tab="versions" onclick="switchTab('versions')">
                                <i class="fa fa-history"></i> 版本
                            </span>
                            <span class="panel-tab" data-tab="comments" onclick="switchTab('comments')">
                                <i class="fa fa-comments"></i> 评论
                                @if($software->comment_count > 0)
                                    ({{ $software->comment_count }})
                                @endif
                            </span>
                        </div>

                        {{-- 详细介绍 --}}
                        <div class="panel-content" id="panelDescription">
                            @if($software->description)
                            <div class="panel-body">{!! $software->description !!}</div>
                            @else
                            <div class="empty-state">
                                <i class="fa fa-file-text-o"></i>
                                <p>暂无详细介绍</p>
                            </div>
                            @endif
                        </div>

                        {{-- 截图 --}}
                        <div class="panel-content" id="panelScreenshots" style="display:none;">
                            @if($software->screenshots->isNotEmpty())
                            <div class="screenshot-list">
                                @foreach($software->screenshots as $screenshot)
                                <button type="button" class="screenshot-item" onclick="openScreenshot('{{ $screenshot->image_url }}')">
                                    <img src="{{ $screenshot->image_url }}" alt="{{ $software->name }} 截图" loading="lazy">
                                </button>
                                @endforeach
                            </div>
                            @else
                            <div class="empty-state">
                                <i class="fa fa-image"></i>
                                <p>暂无截图</p>
                            </div>
                            @endif
                        </div>

                        {{-- 版本列表 --}}
                        <div class="panel-content" id="panelVersions" style="display:none;">
                            <div id="versionListContainer">
                                <div class="empty-state">
                                    <i class="fa fa-spinner fa-spin"></i>
                                    <p>加载中...</p>
                                </div>
                            </div>
                        </div>

                        {{-- 评论区 --}}
                        <div class="panel-content" id="panelComments" style="display:none;">
                            <div class="comment-list" id="commentList">
                                @if($comments->isNotEmpty())
                                    @foreach($comments as $comment)
                                    <div class="comment-item">
                                        <div class="comment-header">
                                            <span class="comment-user">
                                                <i class="fa fa-user-circle"></i> 用户{{ substr(md5($comment->user_id), 0, 8) }}
                                            </span>
                                            <span class="comment-time">{{ $comment->create_time->format('Y-m-d H:i') }}</span>
                                        </div>
                                        <div class="comment-body">{{ $comment->content }}</div>
                                        @if($comment->children->isNotEmpty())
                                        <div class="comment-replies">
                                            @foreach($comment->children as $reply)
                                            <div class="comment-item">
                                                <div class="comment-header">
                                                    <span class="comment-user">
                                                        <i class="fa fa-user-circle"></i> 用户{{ substr(md5($reply->user_id), 0, 8) }}
                                                    </span>
                                                    <span class="comment-time">{{ $reply->create_time->format('Y-m-d H:i') }}</span>
                                                </div>
                                                <div class="comment-body">{{ $reply->content }}</div>
                                            </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                @else
                                <div class="empty-state">
                                    <i class="fa fa-comments-o"></i>
                                    <p>暂无评论，快来抢沙发吧</p>
                                </div>
                                @endif
                            </div>
                            {{-- 评论表单 --}}
                            <div class="comment-form" id="commentForm">
                                <textarea id="commentContent" placeholder="写下你的评论..." rows="2"></textarea>
                                <button onclick="submitComment()"><i class="fa fa-send"></i> 发表</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 右侧边栏 --}}
                <aside class="sidebar-column">
                    {{-- 基本信息 --}}
                    <div class="sidebar-card">
                        <h3 class="sidebar-card-title"><i class="fa fa-info-circle"></i> 基本信息</h3>
                        <div class="info-list">
                            @if($software->supported_languages)
                            <div class="info-item">
                                <i class="fa fa-language"></i>
                                <span class="info-item-label">语言</span>
                                <span class="info-item-value">{{ $software->supported_languages }}</span>
                            </div>
                            @endif
                            @if($software->dev_language)
                            <div class="info-item">
                                <i class="fa fa-code"></i>
                                <span class="info-item-label">开发语言</span>
                                <span class="info-item-value">{{ $software->dev_language }}</span>
                            </div>
                            @endif
                            @if($software->currentVersion)
                            <div class="info-item">
                                <i class="fa fa-tag"></i>
                                <span class="info-item-label">版本</span>
                                <span class="info-item-value">v{{ $software->currentVersion->version_no }}</span>
                            </div>
                            @endif
                            @if($software->currentVersion && $software->currentVersion->file_size)
                            <div class="info-item">
                                <i class="fa fa-hdd-o"></i>
                                <span class="info-item-label">大小</span>
                                <span class="info-item-value">{{ formatFileSize($software->currentVersion->file_size) }}</span>
                            </div>
                            @endif
                            @if($software->currentVersion && $software->currentVersion->file_hash)
                            <div class="info-item">
                                <i class="fa fa-shield"></i>
                                <span class="info-item-label">SHA256</span>
                                <span class="info-item-value">
                                    <code class="hash-code" title="{{ $software->currentVersion->file_hash }}" onclick="copyHash(this)" style="cursor:pointer;">{{ substr($software->currentVersion->file_hash, 0, 16) }}...</code>
                                </span>
                            </div>
                            @endif
                            @if($software->website)
                            <div class="info-item">
                                <i class="fa fa-link"></i>
                                <span class="info-item-label">官网</span>
                                <span class="info-item-value"><a href="{{ $software->website }}" target="_blank" rel="nofollow noopener" style="color:var(--primary);">{{ parse_url($software->website, PHP_URL_HOST) ?: $software->website }}</a></span>
                            </div>
                            @endif
                            @if($software->demo_url)
                            <div class="info-item">
                                <i class="fa fa-play-circle"></i>
                                <span class="info-item-label">演示</span>
                                <span class="info-item-value"><a href="{{ $software->demo_url }}" target="_blank" rel="nofollow noopener" style="color:var(--primary);">在线演示</a></span>
                            </div>
                            @endif
                            <div class="info-item">
                                <i class="fa fa-clock-o"></i>
                                <span class="info-item-label">时间</span>
                                <span class="info-item-value">{{ $software->create_time->format('Y-m-d') }}</span>
                            </div>
                        </div>

                        {{-- 评分 --}}
                        <div class="rating-area">
                            <div class="rating-stars" id="ratingStars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa fa-star-o" data-score="{{ $i }}" onclick="submitRating({{ $i }})"></i>
                                @endfor
                            </div>
                            <span class="rating-score">{{ number_format($software->rating_avg, 1) }}</span>
                            <span class="rating-count">{{ $software->rating_count }}人评分</span>
                        </div>
                    </div>

                    {{-- 开发者信息 --}}
                    @if($software->developer)
                    <div class="sidebar-card">
                        <h3 class="sidebar-card-title"><i class="fa fa-user"></i> 开发者</h3>
                        <a href="{{ boxcode_url('/developer/' . $software->developer->identifier) }}" class="developer-mini">
                            <div class="developer-mini-avatar">
                                @if($software->developer->avatar)
                                    <img src="{{ $software->developer->avatar }}" alt="{{ $software->developer->name }}" loading="lazy">
                                @else
                                    <i class="fa fa-user"></i>
                                @endif
                            </div>
                            <div>
                                <div class="developer-mini-name">{{ $software->developer->name }}</div>
                                <div class="developer-mini-count">{{ $software->developer->software_count }} 个软件</div>
                            </div>
                        </a>
                    </div>
                    @endif

                    {{-- 标签 --}}
                    @if($software->tags->isNotEmpty())
                    <div class="sidebar-card">
                        <h3 class="sidebar-card-title"><i class="fa fa-tags"></i> 标签</h3>
                        <div class="tag-list">
                            @foreach($software->tags as $tag)
                            <a href="{{ boxcode_url('/tag/' . ($tag->name ?? $tag->tag_name)) }}" class="tag-link">
                                <i class="fa fa-hashtag"></i> {{ $tag->name ?? $tag->tag_name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- 相关推荐 --}}
                    @if($related->isNotEmpty())
                    <div class="sidebar-card">
                        <h3 class="sidebar-card-title"><i class="fa fa-thumbs-up"></i> 相关推荐</h3>
                        <div class="related-list">
                            @foreach($related as $item)
                            <a href="{{ boxcode_url('/software/' . $item->slug) }}" class="related-item">
                                <div class="related-item-icon">
                                    @if($item->icon)
                                        <img src="{{ $item->icon }}" alt="{{ $item->name }}" loading="lazy">
                                    @else
                                        <i class="fa fa-cube"></i>
                                    @endif
                                </div>
                                <span class="related-item-name">{{ $item->name }}</span>
                                <span class="related-item-downloads">{{ number_format($item->download_count) }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </aside>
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

    {{-- Toast提示 --}}
    <div class="toast" id="toast"></div>

    <script>
    (function(){
        var slug = '{{ $software->slug }}';
        var softwareId = {{ $software->id }};
        var apiBase = '/api/niuren/boxcode/v1';

        // 是否有源码（用于下载前协议确认）
        var hasSourceCode = {{ $software->has_source_code ? 'true' : 'false' }};
        var pendingDownloadType = null;
        var pendingVersionId = null;

        // 防重复标记
        var isDownloading = false;
        var isFavoriting = false;
        var isRating = false;
        var isCommenting = false;

        // Toast提示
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

        // 复制SHA256校验值
        window.copyHash = function(el) {
            var hash = el.getAttribute('title');
            if (!hash) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(hash).then(function(){
                    showToast('SHA256已复制到剪贴板', 'success');
                }).catch(function(){
                    fallbackCopy(hash);
                });
            } else {
                fallbackCopy(hash);
            }
        };
        function fallbackCopy(text) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed'; ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); showToast('SHA256已复制到剪贴板', 'success'); }
            catch(e) { showToast('复制失败，请手动选择复制', 'error'); }
            document.body.removeChild(ta);
        }

        // 搜索前端校验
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

        // Tab切换
        window.switchTab = function(tab) {
            document.querySelectorAll('.panel-tab').forEach(function(t){ t.classList.remove('active'); });
            document.querySelector('[data-tab="' + tab + '"]').classList.add('active');

            var panels = {
                description: 'panelDescription',
                screenshots: 'panelScreenshots',
                versions: 'panelVersions',
                comments: 'panelComments'
            };
            Object.values(panels).forEach(function(id){ document.getElementById(id).style.display = 'none'; });
            document.getElementById(panels[tab]).style.display = 'block';

            // 切换版本Tab时加载数据
            if (tab === 'versions') {
                loadVersions();
            }
        };

        // 骨架屏渲染（版本列表）
        function renderVersionSkeleton() {
            var html = '<div class="version-list">';
            for (var i = 0; i < 4; i++) {
                html += '<div class="skeleton-version-item">' +
                    '<div class="skeleton-version-left">' +
                        '<div class="skeleton-line" style="width:100px;"></div>' +
                        '<div class="skeleton-line skeleton-line-sm" style="margin-top:4px;"></div>' +
                    '</div>' +
                    '<div class="skeleton-version-btn"></div>' +
                '</div>';
            }
            html += '</div>';
            return html;
        }

        // 错误重试区域
        function renderVersionError(retryFn) {
            var fnStr = String(retryFn);
            return '<div class="retry-area">' +
                '<i class="fa fa-exclamation-circle"></i>' +
                '<p>版本列表加载失败</p>' +
                '<button class="retry-btn" onclick="(' + fnStr + ')()">' +
                    '<i class="fa fa-refresh"></i> 重新加载' +
                '</button>' +
            '</div>';
        }

        // 加载版本列表
        function loadVersions() {
            var container = document.getElementById('versionListContainer');
            if (container.getAttribute('data-loaded')) return;

            // 显示骨架屏
            container.innerHTML = renderVersionSkeleton();

            fetch(apiBase + '/software/' + slug + '/versions')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data && res.data.length) {
                        var html = '<div class="version-list">';
                        res.data.forEach(function(v){
                            var badge = v.is_current ? ' <span style="background:var(--success-light);color:var(--success);padding:1px 6px;border-radius:4px;font-size:11px;margin-left:6px;">当前版本</span>' : '';
                            html += '<div class="version-item">' +
                                '<div class="version-info">' +
                                    '<div class="version-no">v' + v.version_no + badge + '</div>' +
                                    '<div class="version-meta">' + v.file_size + ' / ' + v.create_time + ' / ' + (v.download_count || 0) + '次下载' + (v.file_hash ? ' / <code class="hash-code" title="' + v.file_hash + '" onclick="copyHash(this)" style="cursor:pointer;">SHA256:' + v.file_hash.substring(0,10) + '...</code>' : '') + '</div>' +
                                    (v.changelog ? '<div class="version-changelog">' + v.changelog + '</div>' : '') +
                                '</div>' +
                                '<button class="version-dl-btn" onclick="handleDownloadVersion(' + v.id + ')"><i class="fa fa-download"></i> 下载</button>' +
                            '</div>';
                        });
                        html += '</div>';
                        container.innerHTML = html;
                    } else {
                        container.innerHTML = '<div class="empty-state"><i class="fa fa-inbox"></i><p>暂无版本记录</p></div>';
                    }
                    container.setAttribute('data-loaded', '1');
                })
                .catch(function(){
                    container.innerHTML = renderVersionError(function(){ _retryLoadVersions(); });
                    container.removeAttribute('data-loaded');
                });
        }

        // 版本加载重试
        window._retryLoadVersions = function() {
            var container = document.getElementById('versionListContainer');
            container.removeAttribute('data-loaded');
            loadVersions();
        };

        // 下载处理（防重复点击 + 源码协议确认）
        window.handleDownload = function() {
            if (isDownloading) return;
            if (hasSourceCode) {
                showLicenseConfirm(1, null);
            } else {
                doDownload(1, null);
            }
        };

        // 指定版本下载（防重复点击 + 源码协议确认）
        window.handleDownloadVersion = function(versionId) {
            if (isDownloading) return;
            if (hasSourceCode) {
                showLicenseConfirm(1, versionId);
            } else {
                doDownload(1, versionId);
            }
        };

        // 显示开源协议确认弹窗
        function showLicenseConfirm(downloadType, versionId) {
            isDownloading = true;
            pendingDownloadType = downloadType;
            pendingVersionId = versionId;
            document.getElementById('licenseConfirm').classList.add('active');
        }

        // 关闭协议确认弹窗
        window.closeLicenseConfirm = function() {
            document.getElementById('licenseConfirm').classList.remove('active');
            isDownloading = false;
            pendingDownloadType = null;
            pendingVersionId = null;
        };

        // 同意协议后执行下载
        window.confirmDownload = function() {
            var downloadType = pendingDownloadType;
            var versionId = pendingVersionId;
            document.getElementById('licenseConfirm').classList.remove('active');
            pendingDownloadType = null;
            pendingVersionId = null;
            doDownload(downloadType, versionId);
        };

        // 实际下载逻辑（签名URL自带有效期，下载记录由服务端downloadFile统一处理）
        function doDownload(downloadType, versionId) {
            var btn = document.getElementById('downloadBtn');
            var originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> 获取中...';
            btn.disabled = true;

            var url = apiBase + '/download/' + slug + '/get-url?download_type=' + downloadType;
            if (versionId) url += '&version_id=' + versionId;

            fetch(url, {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0 && res.data && res.data.url) {
                    window.location.href = res.data.url;
                } else {
                    showToast(res.msg || '获取下载链接失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                if (btn) {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
                isDownloading = false;
            });
        }

        // 收藏切换（防重复点击）
        window.handleFavorite = function() {
            if (isFavoriting) return;
            isFavoriting = true;

            var btn = document.getElementById('favBtn');
            btn.style.pointerEvents = 'none';

            fetch(apiBase + '/software/' + softwareId + '/favorite', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0) {
                    var icon = btn.querySelector('i');
                    var text = document.getElementById('favText');
                    if (res.data.favorited) {
                        btn.classList.add('favorited');
                        icon.className = 'fa fa-heart';
                        text.textContent = '已收藏';
                        showToast('收藏成功');
                    } else {
                        btn.classList.remove('favorited');
                        icon.className = 'fa fa-heart-o';
                        text.textContent = '收藏';
                        showToast('已取消收藏');
                    }
                } else {
                    showToast(res.msg || '操作失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                btn.style.pointerEvents = '';
                isFavoriting = false;
            });
        };

        // 评分（防重复点击）
        window.submitRating = function(score) {
            if (isRating) return;
            isRating = true;

            fetch(apiBase + '/software/' + softwareId + '/rate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ score: score })
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0) {
                    showToast('评分成功');
                    var stars = document.querySelectorAll('#ratingStars i');
                    stars.forEach(function(s, i){
                        s.className = 'fa ' + (i < score ? 'fa-star active' : 'fa-star-o');
                    });
                } else {
                    showToast(res.msg || '评分失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                isRating = false;
            });
        };

        // 发表评论（防重复点击）
        window.submitComment = function() {
            if (isCommenting) return;

            var content = document.getElementById('commentContent').value.trim();
            if (!content) { showToast('请输入评论内容', 'error'); return; }

            isCommenting = true;

            fetch(apiBase + '/software/' + softwareId + '/comment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ content: content })
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0) {
                    showToast('评论成功');
                    document.getElementById('commentContent').value = '';
                    loadComments();
                } else {
                    showToast(res.msg || '评论失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                isCommenting = false;
            });
        };

        // 加载评论
        function loadComments() {
            fetch(apiBase + '/software/' + softwareId + '/comments?limit=20')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data && res.data.length) {
                        var html = '';
                        res.data.forEach(function(c){
                            html += '<div class="comment-item">' +
                                '<div class="comment-header">' +
                                    '<span class="comment-user"><i class="fa fa-user-circle"></i> 用户</span>' +
                                    '<span class="comment-time">' + c.create_time + '</span>' +
                                '</div>' +
                                '<div class="comment-body">' + c.content + '</div>';
                            if (c.children && c.children.length) {
                                html += '<div class="comment-replies">';
                                c.children.forEach(function(reply){
                                    html += '<div class="comment-item">' +
                                        '<div class="comment-header">' +
                                            '<span class="comment-user"><i class="fa fa-user-circle"></i> 用户</span>' +
                                            '<span class="comment-time">' + reply.create_time + '</span>' +
                                        '</div>' +
                                        '<div class="comment-body">' + reply.content + '</div>' +
                                    '</div>';
                                });
                                html += '</div>';
                            }
                            html += '</div>';
                        });
                        document.getElementById('commentList').innerHTML = html;
                    } else {
                        document.getElementById('commentList').innerHTML = '<div class="empty-state"><i class="fa fa-comments-o"></i><p>暂无评论，快来抢沙发吧</p></div>';
                    }
                });
        }

        // 打开截图
        window.openScreenshot = function(url) {
            var overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:pointer;';
            overlay.innerHTML = '<img src="' + url + '" alt="放大预览" style="max-width:90%;max-height:90%;border-radius:8px;">';
            overlay.onclick = function(){ overlay.remove(); };
            document.body.appendChild(overlay);
        };
    })();
    </script>

    {{-- 开源协议确认弹窗 --}}
    <div class="license-modal-overlay" id="licenseConfirm" onclick="if(event.target===this) closeLicenseConfirm()">
        <div class="license-modal">
            <div class="license-modal-title">
                <i class="fa fa-balance-scale"></i>
                <span>开源协议确认</span>
            </div>
            <div class="license-modal-body">
                本软件包含源代码，下载即表示您已阅读并同意遵守
                <a href="{{ url(boxcode_url('/legal/license')) }}" target="_blank">开源协议说明</a>
                及
                <a href="{{ url(boxcode_url('/legal/terms')) }}" target="_blank">用户服务协议</a>
                的相关条款。请尊重开发者劳动成果，遵守开源协议约定。
            </div>
            <div class="license-modal-actions">
                <button class="btn-cancel" onclick="closeLicenseConfirm()">我再想想</button>
                <button class="btn-confirm" id="licenseConfirmBtn" onclick="confirmDownload()">同意并下载</button>
            </div>
        </div>
    </div>

    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>