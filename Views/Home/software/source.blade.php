<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>源码详情 - {{ $software->name }} - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="{{ $software->name }} 源码详情，开源许可：{{ $software->open_source_license ?: '未知' }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/software/' . $software->slug)) }}">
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
            --bg-alpha: rgba(255,255,255,.95); --tag-license-bg: #e8eaf6; --tag-license-color: #3f51b5; --hero-start: #ecfdf5; --hero-end: #eff6ff; --hero-icon-dark: #15803d; --code-bg: #1e293b; --code-color: #e2e8f0; --text-footer: rgba(255,255,255,.6); --border-footer: rgba(255,255,255,.1);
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

        /* ========== 源码头部 ========== */
        .source-hero {
            background: linear-gradient(135deg, var(--hero-start) 0%, var(--success-light) 50%, var(--hero-end) 100%);
            padding: 40px 0 36px;
        }
        .source-hero-inner {
            display: flex; align-items: center; gap: 20px;
        }
        .source-hero-icon {
            width: 80px; height: 80px; border-radius: 20px;
            background: linear-gradient(135deg, var(--success), var(--hero-icon-dark));
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 36px; color: var(--bg);
            box-shadow: 0 6px 18px rgba(22,163,74,.28);
        }
        .source-hero-title {
            font-size: 26px; font-weight: 800; color: var(--text);
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .source-hero-software {
            font-size: 16px; color: var(--text-third);
            margin-top: 4px;
        }
        .source-hero-software a {
            color: var(--primary); font-weight: 500; transition: color var(--dur);
        }
        .source-hero-software a:hover { color: var(--primary-dark); }
        .source-hero-meta {
            display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap;
        }
        .source-meta-tag {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 12px; border-radius: var(--radius-full);
            font-size: 13px; font-weight: 500;
        }
        .source-meta-tag.license { background: var(--tag-license-bg); color: var(--tag-license-color); }
        .source-meta-tag.lang { background: var(--primary-light); color: var(--primary); }
        .source-meta-tag.platform { background: var(--warning-light); color: var(--warning); }

        /* ========== 内容区域 ========== */
        .section { padding: 32px 0; }
        .section-title {
            font-size: 20px; font-weight: 700; color: var(--text);
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }
        .section-title i { color: var(--primary); }

        /* 源码卡片 */
        .source-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 28px;
            margin-bottom: 24px;
        }
        .source-card-header {
            display: flex; align-items: center; gap: 10px; margin-bottom: 16px;
        }
        .source-card-header i { font-size: 18px; color: var(--primary); }
        .source-card-header h3 { font-size: 17px; font-weight: 700; color: var(--text); }
        .source-card-body {
            font-size: 14px; color: var(--text-secondary); line-height: 1.8;
        }
        .source-card-body pre {
            background: var(--code-bg); color: var(--code-color); padding: 20px; border-radius: var(--radius);
            overflow-x: auto; font-size: 13px; line-height: 1.7; font-family: "Fira Code", "Consolas", monospace;
            white-space: pre-wrap; word-break: break-all;
        }
        .source-card-body code {
            background: var(--bg-muted); padding: 2px 6px; border-radius: 4px;
            font-size: 13px; color: var(--danger); font-family: "Fira Code", "Consolas", monospace;
        }

        /* 操作按钮 */
        .source-actions {
            display: flex; gap: 12px; flex-wrap: wrap;
        }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 28px; border-radius: var(--radius-full);
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--bg); font-size: 15px; font-weight: 600;
            border: none; box-shadow: var(--shadow-brand);
            transition: transform var(--dur), opacity var(--dur); cursor: pointer;
        }
        .btn-primary:hover { transform: translateY(-1px); opacity: .9; }
        .btn-outline {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 24px; border-radius: var(--radius-full);
            background: var(--bg); color: var(--primary);
            font-size: 15px; font-weight: 600;
            border: 1px solid var(--primary);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur), opacity var(--dur), transform var(--dur);
        }
        .btn-outline:hover { background: var(--primary); color: var(--bg); }
        .btn-success {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 12px 28px; border-radius: var(--radius-full);
            background: linear-gradient(135deg, var(--success), var(--hero-icon-dark));
            color: var(--bg); font-size: 15px; font-weight: 600;
            border: none; box-shadow: 0 6px 18px rgba(22,163,74,.22);
            transition: transform var(--dur), opacity var(--dur); cursor: pointer;
        }
        .btn-success:hover { transform: translateY(-1px); opacity: .9; }

        /* 两栏网格 */
        .source-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .source-info-item {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px;
        }
        .source-info-item dt {
            font-size: 12px; font-weight: 600; color: var(--text-light);
            text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px;
            display: flex; align-items: center; gap: 6px;
        }
        .source-info-item dt i { font-size: 13px; }
        .source-info-item dd {
            font-size: 15px; font-weight: 600; color: var(--text);
        }

        /* 免责声明 */
        .disclaimer {
            background: var(--warning-light); border: 1px solid var(--warning);
            border-radius: var(--radius); padding: 16px 20px; margin-top: 24px;
            display: flex; gap: 10px;
        }
        .disclaimer i { color: var(--warning); font-size: 18px; margin-top: 2px; }
        .disclaimer p { font-size: 13px; color: var(--text-secondary); line-height: 1.6; }

        /* 空状态 */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state i { font-size: 40px; color: var(--text-light); display: block; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; color: var(--text-third); }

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
        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .source-grid { grid-template-columns: 1fr; }
            .source-hero-inner { flex-direction: column; align-items: center; text-align: center; }
            .source-hero-icon { width: 64px; height: 64px; font-size: 28px; }
            .source-hero-title { font-size: 22px; justify-content: center; }
            .source-hero-meta { justify-content: center; }
            .source-actions { justify-content: center; }
            .source-card { padding: 20px; }
            .header-nav { display: none; }
        }
        @media (max-width: 480px) {
            .source-hero { padding: 28px 0 24px; }
            .source-hero-title { font-size: 20px; }
            .btn-primary, .btn-success { padding: 10px 20px; font-size: 14px; }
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
                    @php
                        $platformLabels = [
                            'pc' => 'PC端软件', 'mobile' => '移动端软件',
                            'web' => 'Web类工具', 'other' => '其他平台',
                        ];
                        $platformLabel = $platformLabels[$software->platform] ?? $software->platform;
                    @endphp
                    <a href="{{ boxcode_url('/' . $software->platform) }}">{{ $platformLabel }}</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <a href="{{ boxcode_url('/software/' . $software->slug) }}">{{ $software->name }}</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>源码详情</span>
                </div>
            </div>
        </div>

        {{-- 源码头部 --}}
        <section class="source-hero">
            <div class="container">
                <div class="source-hero-inner">
                    <div class="source-hero-icon">
                        <i class="fa fa-code"></i>
                    </div>
                    <div>
                        <h1 class="source-hero-title">
                            源码详情
                            <span style="font-size:14px;font-weight:400;color:var(--text-third);">v{{ $software->currentVersion->version_no ?? '暂无' }}</span>
                        </h1>
                        <p class="source-hero-software">
                            所属软件：<a href="{{ boxcode_url('/software/' . $software->slug) }}">{{ $software->name }}</a>
                        </p>
                        <div class="source-hero-meta">
                            @if($software->open_source_license)
                            <span class="source-meta-tag license">
                                <i class="fa fa-balance-scale"></i> {{ $software->open_source_license }}
                            </span>
                            @endif
                            @if($software->dev_language)
                            <span class="source-meta-tag lang">
                                <i class="fa fa-code"></i> {{ $software->dev_language }}
                            </span>
                            @endif
                            <span class="source-meta-tag platform">
                                <i class="fa fa-{{ ['pc'=>'desktop','mobile'=>'mobile','web'=>'globe','other'=>'ellipsis-h'][$software->platform] ?? 'cube' }}"></i>
                                {{ $platformLabel }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 基本信息 --}}
        <section class="section" style="padding-bottom: 0;">
            <div class="container">
                <h2 class="section-title"><i class="fa fa-info-circle"></i> 源码信息</h2>
                <div class="source-grid">
                    <div class="source-info-item">
                        <dt><i class="fa fa-balance-scale"></i> 开源许可证</dt>
                        <dd>{{ $software->open_source_license ?: '未指定' }}</dd>
                    </div>
                    <div class="source-info-item">
                        <dt><i class="fa fa-code"></i> 开发语言</dt>
                        <dd>{{ $software->dev_language ?: '未指定' }}</dd>
                    </div>
                    <div class="source-info-item">
                        <dt><i class="fa fa-download"></i> 软件下载量</dt>
                        <dd>{{ number_format($software->download_count) }}</dd>
                    </div>
                    <div class="source-info-item">
                        <dt><i class="fa fa-cloud-download"></i> 源码下载量</dt>
                        <dd>{{ number_format($software->source_download_count) }}</dd>
                    </div>
                    @if($software->currentVersion && $software->currentVersion->source_file_size)
                    <div class="source-info-item">
                        <dt><i class="fa fa-file-archive-o"></i> 源码包大小</dt>
                        <dd>{{ formatFileSize($software->currentVersion->source_file_size) }}</dd>
                    </div>
                    @endif
                    <div class="source-info-item">
                        <dt><i class="fa fa-star"></i> 软件评分</dt>
                        <dd>{{ number_format($software->rating_avg, 1) }} ({{ $software->rating_count }}人)</dd>
                    </div>
                </div>
            </div>
        </section>

        {{-- 开发环境 --}}
        @if($software->dev_environment)
        <section class="section">
            <div class="container">
                <h2 class="section-title"><i class="fa fa-cogs"></i> 开发环境</h2>
                <div class="source-card">
                    <div class="source-card-body">{!! nl2br(e($software->dev_environment)) !!}</div>
                </div>
            </div>
        </section>
        @endif

        {{-- 编译指南 --}}
        @if($software->compile_guide)
        <section class="section" style="padding-top: 0;">
            <div class="container">
                <h2 class="section-title"><i class="fa fa-wrench"></i> 编译指南</h2>
                <div class="source-card">
                    <div class="source-card-body">
                        <pre>{{ $software->compile_guide }}</pre>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- 使用指南 --}}
        @if($software->source_usage_guide)
        <section class="section" style="padding-top: 0;">
            <div class="container">
                <h2 class="section-title"><i class="fa fa-book"></i> 源码使用说明</h2>
                <div class="source-card">
                    <div class="source-card-body">{!! nl2br(e($software->source_usage_guide)) !!}</div>
                </div>
            </div>
        </section>
        @endif

        {{-- 操作区 --}}
        <section class="section" style="padding-top: 0;">
            <div class="container">
                <div class="source-actions">
                    <button class="btn-success" onclick="handleSourceDownload()">
                        <i class="fa fa-cloud-download"></i> 下载源码包
                    </button>
                    <a href="{{ boxcode_url('/software/' . $software->slug) }}" class="btn-outline">
                        <i class="fa fa-arrow-left"></i> 返回软件详情
                    </a>
                    <button class="btn-primary" onclick="handleDownload()">
                        <i class="fa fa-download"></i> 下载软件
                    </button>
                </div>

                {{-- 免责声明 --}}
                @if($software->disclaimer)
                <div class="disclaimer">
                    <i class="fa fa-exclamation-triangle"></i>
                    <div>
                        <strong style="display:block;margin-bottom:4px;font-size:14px;color:var(--text);">免责声明</strong>
                        <p>{{ $software->disclaimer }}</p>
                    </div>
                </div>
                @endif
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

    {{-- Toast --}}
    <div class="toast" id="toast"></div>

    <script>
    (function(){
        var slug = '{{ $software->slug }}';
        var apiBase = '/api/niuren/boxcode/v1';

        var isDownloading = false;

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

        // 下载源码（防重复点击）
        window.handleSourceDownload = function() {
            if (isDownloading) return;
            isDownloading = true;

            fetch(apiBase + '/download/' + slug + '/get-url?download_type=2', {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0 && res.data && res.data.url) {
                    fetch(apiBase + '/download/' + slug + '/callback', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ download_type: 2, version_id: res.data.version_id })
                    }).catch(function(){});
                    window.open(res.data.url, '_blank');
                } else {
                    showToast(res.msg || '获取下载链接失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                isDownloading = false;
            });
        };

        // 下载软件（防重复点击）
        window.handleDownload = function() {
            if (isDownloading) return;
            isDownloading = true;

            fetch(apiBase + '/download/' + slug + '/get-url?download_type=1', {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (res.code === 0 && res.data && res.data.url) {
                    fetch(apiBase + '/download/' + slug + '/callback', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ download_type: 1, version_id: res.data.version_id })
                    }).catch(function(){});
                    window.open(res.data.url, '_blank');
                } else {
                    showToast(res.msg || '获取下载链接失败', 'error');
                }
            }).catch(function(){
                showToast('网络错误，请重试', 'error');
            }).finally(function(){
                isDownloading = false;
            });
        };
    })();
    </script>
    @include('niuren.boxcode::Home.partials.cookie-consent')
</body>
</html>