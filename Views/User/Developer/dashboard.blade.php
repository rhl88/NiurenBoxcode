<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>开发者面板 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="开发者数据面板">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root {
            --primary: #2563eb; --primary-dark: #1d4ed8; --primary-light: #dbeafe;
            --primary-lighter: #eff6ff; --primary-rgb: 37,99,235;
            --accent: #f97316; --success: #16a34a; --success-light: #dcfce7;
            --danger: #dc2626; --danger-light: #fee2e2; --warning: #f59e0b; --warning-light: #fef3c7;
            --text: #0f172a; --text-secondary: #475569; --text-third: #64748b; --text-light: #94a3b8;
            --bg: #ffffff; --bg-gray: #f8fafc; --bg-muted: #f1f5f9; --bg-dark: #0b1220;
            --border: #e2e8f0; --border-strong: #cbd5e1;
            --shadow: 0 1px 2px rgba(15,23,42,.04),0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06),0 6px 16px rgba(15,23,42,.08);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --max-width: 1200px; --header-height: 64px;
            --purple: #7c3aed; --purple-light: #ede9fe; --bg-alpha: rgba(255,255,255,.95);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:"PingFang SC","Microsoft YaHei","Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;color:var(--text);background:var(--bg-gray);line-height:1.6;-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none}img{max-width:100%;display:block}button{cursor:pointer;font-family:inherit}
        .container{max-width:var(--max-width);margin:0 auto;padding:0 20px}

        /* 头部 */
        .header{position:fixed;top:0;left:0;right:0;z-index:1000;height:var(--header-height);background:var(--bg-alpha);backdrop-filter:blur(8px);border-bottom:1px solid var(--border);display:flex;align-items:center}
        .header-inner{display:flex;align-items:center;justify-content:space-between;max-width:var(--max-width);width:100%;margin:0 auto;padding:0 20px}
        .header-logo{display:flex;align-items:center;gap:10px;font-size:20px;font-weight:700;color:var(--primary)}
        .header-logo i{font-size:26px}
        .header-nav{display:flex;align-items:center;gap:32px}
        .header-nav a{font-size:14px;color:var(--text-secondary);transition:color var(--dur,.28s);font-weight:500}
        .header-nav a:hover,.header-nav a.active{color:var(--primary)}
        .header-search{display:flex;align-items:center;gap:8px;background:var(--bg-muted);border-radius:var(--radius-full);padding:8px 16px;transition:box-shadow var(--dur,.28s)}
        .header-search:focus-within{box-shadow:0 0 0 3px rgba(var(--primary-rgb,37,99,235),.15)}
        .header-search input{border:none;outline:none;background:transparent;font-size:14px;color:var(--text);width:180px}
        .header-search input::placeholder{color:var(--text-light)}
        .header-search button{border:none;background:var(--primary);color:var(--bg);width:30px;height:30px;border-radius:var(--radius-full);display:flex;align-items:center;justify-content:center;font-size:14px;transition:background var(--dur,.28s)}
        .header-search button:hover{background:var(--primary-dark)}

        /* 面包屑 */
        .breadcrumb-bar{background:var(--bg);border-bottom:1px solid var(--border);padding:12px 0}
        .breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--text-third)}
        .breadcrumb a:hover{color:var(--primary)}
        .sep{font-size:10px}

        /* 面板 Hero */
        .dev-hero{padding:36px 0 28px;background:var(--bg)}
        .dev-hero-inner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px}
        .dev-hero-info h1{font-size:26px;font-weight:700;margin-bottom:6px}
        .dev-hero-info p{color:var(--text-secondary);font-size:14px}

        /* 统计卡片 */
        .stats-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:28px}
        .stat-card{background:var(--bg);border-radius:var(--radius);padding:24px;border:1px solid var(--border);display:flex;align-items:center;gap:16px;transition:transform .2s}
        .stat-card:hover{transform:translateY(-2px)}
        .stat-icon{width:48px;height:48px;border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
        .stat-icon.blue{background:var(--primary-light);color:var(--primary)}
        .stat-icon.green{background:var(--success-light);color:var(--success)}
        .stat-icon.orange{background:var(--warning-light);color:var(--warning)}
        .stat-icon.purple{background:var(--purple-light);color:var(--purple)}
        .stat-icon.red{background:var(--danger-light);color:var(--danger)}
        .stat-num{font-size:28px;font-weight:700;line-height:1.2}
        .stat-label{font-size:13px;color:var(--text-third);margin-top:2px}

        /* 快捷入口 */
        .quick-actions{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:32px}
        .quick-action{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:var(--radius);font-size:14px;font-weight:500;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;border:1px solid var(--border);background:var(--bg)}
        .quick-action:hover{background:var(--bg-muted);border-color:var(--border-strong)}
        .quick-action.primary{background:var(--primary);color:var(--bg);border-color:var(--primary)}
        .quick-action.primary:hover{background:var(--primary-dark)}

        /* 页脚 */
        .footer{margin-top:60px;border-top:1px solid var(--border);background:var(--bg);padding:24px 0}
        .footer-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px;text-align:center}
        .footer-links{display:flex;justify-content:center;gap:24px;margin-bottom:12px;flex-wrap:wrap}
        .footer-links a{font-size:13px;color:var(--text-third);transition:color .2s}
        .footer-links a:hover{color:var(--primary)}
        .footer-copyright{font-size:12px;color:var(--text-light)}

        @media (max-width:768px){.header{backdrop-filter:none;background:var(--bg)}
            .header-nav{display:none}
            .stats-grid{grid-template-columns:repeat(2,1fr)}
            .dev-hero-info h1{font-size:20px}
            .stat-num{font-size:22px}
        }

        /* 骨架屏 */
        .skeleton{background:linear-gradient(90deg,var(--bg-muted) 25%,var(--border) 37%,var(--bg-muted) 63%);background-size:400% 100%;animation:skeleton-loading 1.4s ease infinite;border-radius:6px}
        @keyframes skeleton-loading{0%{background-position:100% 50%}100%{background-position:0 50%}}
        .skeleton-text{height:14px;margin-bottom:8px}
        .skeleton-text.short{width:60%}
        .skeleton-num{height:28px;width:60%;margin-bottom:4px}

        /* Toast */
        .toast{position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:12px 24px;border-radius:var(--radius);font-size:14px;animation:toastIn .28s cubic-bezier(.16,1,.3,1),toastOut .3s 2.5s cubic-bezier(.16,1,.3,1)}
        .toast-success{background:var(--success);color:var(--bg)}
        .toast-error{background:var(--danger);color:var(--bg)}
        .toast-warning{background:var(--warning);color:var(--bg)}
        @keyframes toastIn{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
        @keyframes toastOut{from{opacity:1}to{opacity:0}}

        /* 重试按钮 */
        .retry-hint{display:none;text-align:center;padding:12px 0;color:var(--text-third);font-size:13px}
        .retry-hint .btn-retry{display:inline-flex;align-items:center;gap:4px;margin-left:8px;padding:4px 14px;border-radius:var(--radius-full);border:1px solid var(--border);background:var(--bg);color:var(--primary);font-size:13px;cursor:pointer;font-family:inherit}
        .retry-hint .btn-retry:hover{background:var(--primary-lighter)}

        /* 无障碍 - 跳过导航 */
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .sr-only-focusable:focus{position:fixed;top:0;left:0;z-index:10000;width:auto;height:auto;padding:12px 24px;margin:0;overflow:visible;clip:auto;white-space:normal;background:var(--primary);color:var(--bg);font-size:14px;font-weight:600;text-decoration:none;border-radius:0 0 var(--radius) 0}

        @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <a href="#main-content" class="sr-only sr-only-focusable">跳到主要内容</a>
    {{-- 头部导航 --}}
    @include('niuren.boxcode::Home.partials.header')

    <main id="main-content" style="padding-top:var(--header-height)">
        <div class="breadcrumb-bar">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ boxcode_url() }}"><i class="fa fa-home"></i> 首页</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>开发者面板</span>
                </div>
            </div>
        </div>

        <section class="dev-hero">
            <div class="container">
                <div class="dev-hero-inner">
                    <div class="dev-hero-info">
                        <h1>开发者面板</h1>
                        <p id="devName">欢迎回来，加载中...</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="stats-grid" id="statsGrid">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fa fa-cubes"></i></div>
                        <div><div class="stat-num" id="statSoftware"><span class="skeleton skeleton-num" style="display:inline-block;"></span></div><div class="stat-label">软件总数</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
                        <div><div class="stat-num" id="statPublished"><span class="skeleton skeleton-num" style="display:inline-block;"></span></div><div class="stat-label">已发布</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange"><i class="fa fa-clock-o"></i></div>
                        <div><div class="stat-num" id="statAuditing"><span class="skeleton skeleton-num" style="display:inline-block;"></span></div><div class="stat-label">审核中</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="fa fa-download"></i></div>
                        <div><div class="stat-num" id="statDownloads"><span class="skeleton skeleton-num" style="display:inline-block;"></span></div><div class="stat-label">总下载量</div></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="fa fa-star"></i></div>
                        <div><div class="stat-num" id="statRating"><span class="skeleton skeleton-num" style="display:inline-block;"></span></div><div class="stat-label">平均评分</div></div>
                    </div>
                </div>
                <div class="retry-hint" id="retryHint">
                    数据加载失败 <button class="btn-retry" onclick="loadStats()"><i class="fa fa-refresh"></i> 重试</button>
                </div>

                <div class="quick-actions">
                    <a href="{{ boxcode_url('/user/developer/software') }}" class="quick-action">
                        <i class="fa fa-list-alt"></i> 软件管理
                    </a>
                    <a href="{{ boxcode_url('/user/developer/software/create') }}" class="quick-action primary">
                        <i class="fa fa-plus"></i> 新增软件
                    </a>
                </div>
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
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} {{ config('apps.niuren.boxcode.site_name', '盒码') }}. All rights reserved.</p>
        </div>
    </footer>

    <script>
    (function(){
        var apiBase = '/api/user/niuren/boxcode/v1';
        var isAuthError = false;

        function formatNum(n) {
            if (n >= 10000) return (n/10000).toFixed(1) + '万';
            if (n >= 1000) return (n/1000).toFixed(1) + 'k';
            return String(n);
        }

        function showToast(msg, type) {
            type = type || 'success';
            var el = document.createElement('div');
            el.className = 'toast toast-' + type;
            el.textContent = msg;
            document.body.appendChild(el);
            setTimeout(function(){ el.remove(); }, 3000);
        }

        function removeSkeletons() {
            var skels = document.querySelectorAll('.skeleton');
            for (var i = 0; i < skels.length; i++) {
                skels[i].classList.remove('skeleton', 'skeleton-num', 'skeleton-text');
            }
        }

        function showRetryHint() {
            document.getElementById('retryHint').style.display = 'block';
        }

        function hideRetryHint() {
            document.getElementById('retryHint').style.display = 'none';
        }

        var isLoading = false;

        function loadStats() {
            if (isLoading) return;
            isLoading = true;
            var devNameEl = document.getElementById('devName');
            if (devNameEl.textContent !== '加载中...' && devNameEl.textContent !== '数据加载失败') {
                devNameEl.textContent = '加载中...';
            }
            hideRetryHint();

            fetch(apiBase + '/developer/stats')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading = false;
                    if (res.code !== 0) {
                        // 权限/认证错误（401/403）跳转申请页
                        if (res.code === 401 || res.code === 403 || (res.msg && (res.msg.indexOf('开发者') !== -1 || res.msg.indexOf('权限') !== -1))) {
                            isAuthError = true;
                            location.href = '{{ boxcode_url("/user/developer/apply") }}';
                            return;
                        }
                        // 其他业务错误显示Toast+重试
                        removeSkeletons();
                        document.getElementById('devName').textContent = '数据加载失败';
                        showToast(res.msg || '数据加载失败', 'error');
                        showRetryHint();
                        return;
                    }
                    var d = res.data;
                    document.getElementById('devName').textContent = d.developer_name + '，欢迎回来';
                    removeSkeletons();
                    document.getElementById('statSoftware').textContent = d.software_count;
                    document.getElementById('statPublished').textContent = d.published_count;
                    document.getElementById('statAuditing').textContent = d.auditing_count;
                    document.getElementById('statDownloads').textContent = formatNum(d.total_downloads);
                    document.getElementById('statRating').textContent = d.avg_rating > 0 ? d.avg_rating : '暂无';
                })
                .catch(function(){
                    isLoading = false;
                    if (isAuthError) return;
                    removeSkeletons();
                    document.getElementById('devName').textContent = '数据加载失败';
                    showToast('网络异常，请检查网络后重试', 'error');
                    showRetryHint();
                });
        }

        loadStats();
    })();
    </script>
</body>
</html>