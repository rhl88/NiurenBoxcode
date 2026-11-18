<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>软件管理 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="开发者软件管理">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root {
            --primary: #2563eb; --primary-dark: #1d4ed8; --primary-light: #dbeafe;
            --primary-lighter: #eff6ff; --primary-rgb: 37,99,235;
            --accent: #f97316; --success: #16a34a; --success-light: #dcfce7;
            --danger: #dc2626; --danger-light: #fee2e2; --danger-hover: #b91c1c;
            --warning: #f59e0b; --warning-light: #fef3c7;
            --text: #0f172a; --text-secondary: #475569; --text-third: #64748b; --text-light: #94a3b8;
            --bg: #ffffff; --bg-gray: #f8fafc; --bg-muted: #f1f5f9; --bg-dark: #0b1220;
            --border: #e2e8f0; --border-strong: #cbd5e1;
            --shadow: 0 1px 2px rgba(15,23,42,.04),0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06),0 6px 16px rgba(15,23,42,.08);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --ease-out: cubic-bezier(.16,1,.3,1); --dur: .28s;
            --max-width: 1200px; --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:"PingFang SC","Microsoft YaHei","Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;color:var(--text);background:var(--bg-gray);line-height:1.6;-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none}img{max-width:100%;display:block}ul{list-style:none}button{cursor:pointer;font-family:inherit}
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

        /* 页面头部 */
        .page-head{padding:32px 0 24px;background:var(--bg)}
        .page-head-inner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px}
        .page-head h1{font-size:22px;font-weight:700}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;border-radius:var(--radius);font-size:14px;font-weight:500;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;border:none}
        .btn-primary{background:var(--primary);color:var(--bg)}
        .btn-primary:hover{background:var(--primary-dark)}
        .btn-outline{background:var(--bg);color:var(--text-secondary);border:1px solid var(--border)}
        .btn-outline:hover{background:var(--bg-muted)}
        .btn-sm{padding:5px 14px;font-size:12px;border-radius:6px}
        .btn-danger{background:var(--danger);color:var(--bg)}
        .btn-danger:hover{background:var(--danger-hover)}

        /* 筛选栏 */
        .filter-bar{background:var(--bg);padding:16px 0;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
        .filter-input{padding:7px 14px;border:1px solid var(--border);border-radius:var(--radius);font-size:14px;outline:none;min-width:220px;font-family:inherit;color:var(--text);transition:border-color .2s}
        .filter-input:focus{border-color:var(--primary)}
        .filter-select{padding:7px 12px;border:1px solid var(--border);border-radius:var(--radius);font-size:14px;outline:none;background:var(--bg);font-family:inherit;color:var(--text);cursor:pointer}

        /* 表格 */
        .table-wrap{background:var(--bg);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden}
        .table{width:100%;border-collapse:collapse}
        .table th{padding:12px 16px;text-align:left;font-size:12px;font-weight:600;color:var(--text-third);text-transform:uppercase;letter-spacing:.5px;background:var(--bg-gray);border-bottom:1px solid var(--border);white-space:nowrap}
        .table td{padding:14px 16px;font-size:13px;border-bottom:1px solid var(--border);vertical-align:middle}
        .table tr:last-child td{border-bottom:none}
        .table tr:hover td{background:var(--primary-lighter)}
        .software-cell{display:flex;align-items:center;gap:12px}
        .software-icon{width:40px;height:40px;border-radius:8px;background:var(--bg-muted);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0}
        .software-icon i{font-size:20px;color:var(--text-light)}
        .software-icon img{width:100%;height:100%;object-fit:cover}
        .software-name{font-weight:600;margin-bottom:2px}
        .software-meta{font-size:12px;color:var(--text-third)}

        .badge{display:inline-block;padding:3px 10px;border-radius:var(--radius-full);font-size:12px;font-weight:500}
        .badge-success{background:var(--success-light);color:var(--success)}
        .badge-warning{background:var(--warning-light);color:var(--warning)}
        .badge-danger{background:var(--danger-light);color:var(--danger)}
        .badge-gray{background:var(--bg-muted);color:var(--text-third)}

        .actions{display:flex;gap:8px}

        /* 分页 */
        .pagination-bar{display:flex;justify-content:center;align-items:center;gap:6px;padding:28px 0}
        .page-btn{min-width:36px;height:36px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:8px;font-size:13px;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;background:var(--bg);padding:0 10px}
        .page-btn:hover:not(:disabled){background:var(--bg-muted);border-color:var(--border-strong)}
        .page-btn.active{background:var(--primary);color:var(--bg);border-color:var(--primary)}
        .page-btn:disabled{opacity:.4;cursor:not-allowed}
        .page-nav{font-size:16px;font-weight:600}
        .page-info{font-size:13px;color:var(--text-third);margin:0 8px}

        /* 骨架屏 */
        .skeleton{background:linear-gradient(90deg,var(--bg-muted) 25%,var(--border) 37%,var(--bg-muted) 63%);background-size:400% 100%;animation:skeleton-loading 1.4s ease infinite;border-radius:6px}
        @keyframes skeleton-loading{0%{background-position:100% 50%}100%{background-position:0 50%}}
        .skeleton-row{height:56px;border-bottom:1px solid var(--border)}
        .skeleton-row:last-child{border-bottom:none}
        .skeleton-cell{padding:14px 16px}
        .skeleton-bar{height:14px;border-radius:4px}
        .skeleton-bar.short{width:60%}
        .skeleton-bar.medium{width:40%}

        /* 重试提示 */
        .retry-hint{display:none;text-align:center;padding:20px 0;color:var(--text-third);font-size:13px}
        .retry-hint .btn-retry{display:inline-flex;align-items:center;gap:4px;margin-left:8px;padding:5px 16px;border-radius:var(--radius-full);border:1px solid var(--border);background:var(--bg);color:var(--primary);font-size:13px;cursor:pointer;font-family:inherit}
        .retry-hint .btn-retry:hover{background:var(--primary-lighter)}

        /* 空状态 */
        .empty-state{padding:60px 20px;text-align:center}
        .empty-state i{font-size:48px;color:var(--text-light);margin-bottom:16px}
        .empty-state p{color:var(--text-secondary);margin-bottom:20px;font-size:15px}

        /* Toast */
        .toast{position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:12px 24px;border-radius:var(--radius);font-size:14px;animation:toastIn var(--dur) var(--ease-out),toastOut .3s 2.2s var(--ease-out)}
        .toast-success{background:var(--success);color:var(--bg)}
        .toast-error{background:var(--danger);color:var(--bg)}
        @keyframes toastIn{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}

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
        @keyframes toastOut{from{opacity:1}to{opacity:0}}

        /* 页脚 */
        .footer{margin-top:40px;border-top:1px solid var(--border);background:var(--bg);padding:24px 0}
        .footer-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px;text-align:center}
        .footer-links{display:flex;justify-content:center;gap:24px;margin-bottom:12px;flex-wrap:wrap}
        .footer-links a{font-size:13px;color:var(--text-third);transition:color .2s}
        .footer-links a:hover{color:var(--primary)}
        .footer-copyright{font-size:12px;color:var(--text-light)}

        @media (max-width:768px){.header{backdrop-filter:none;background:var(--bg)}
            .header-nav{display:none}
            .table{display:block;overflow-x:auto}
            .actions{flex-wrap:wrap}
            .page-head h1{font-size:18px}
        }

        /* 无障碍 - 跳过导航 */
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .sr-only-focusable:focus{position:static;width:auto;height:auto;padding:8px 16px;margin:0;overflow:visible;clip:auto;white-space:normal;background:var(--primary);color:var(--bg);z-index:9999;border-radius:0 0 var(--radius) var(--radius);text-decoration:none;font-weight:500}

        @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <a href="#main-content" class="sr-only sr-only-focusable">跳到主要内容</a>
    @include('niuren.boxcode::Home.partials.header')

    <main id="main-content" style="padding-top:var(--header-height)">
        <div class="breadcrumb-bar">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ boxcode_url() }}"><i class="fa fa-home"></i> 首页</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <a href="{{ boxcode_url('/user/developer/dashboard') }}">开发者面板</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>软件管理</span>
                </div>
            </div>
        </div>

        <div class="page-head">
            <div class="container">
                <div class="page-head-inner">
                    <h1>软件管理</h1>
                    <a href="{{ boxcode_url('/user/developer/software/create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> 新增软件</a>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="filter-bar">
                <input type="text" class="filter-input" id="keywordInput" placeholder="搜索软件名称..." oninput="loadList(1)">
                <select class="filter-select" id="statusFilter" onchange="loadList(1)">
                    <option value="">全部状态</option>
                    <option value="1">已上架</option>
                    <option value="0">已下架</option>
                </select>
                <select class="filter-select" id="auditFilter" onchange="loadList(1)">
                    <option value="">全部审核</option>
                    <option value="0">待审核</option>
                    <option value="1">已通过</option>
                    <option value="2">已驳回</option>
                </select>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>软件</th>
                            <th>平台</th>
                            <th>版本</th>
                            <th>下载</th>
                            <th>审核状态</th>
                            <th>上架状态</th>
                            <th>更新时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr class="skeleton-row"><td class="skeleton-cell" colspan="8"><span class="skeleton skeleton-bar" style="display:inline-block;width:70%;"></span><br><span class="skeleton skeleton-bar short" style="display:inline-block;margin-top:8px;"></span></td></tr>
                        <tr class="skeleton-row"><td class="skeleton-cell" colspan="8"><span class="skeleton skeleton-bar" style="display:inline-block;width:65%;"></span><br><span class="skeleton skeleton-bar short" style="display:inline-block;margin-top:8px;"></span></td></tr>
                        <tr class="skeleton-row"><td class="skeleton-cell" colspan="8"><span class="skeleton skeleton-bar" style="display:inline-block;width:72%;"></span><br><span class="skeleton skeleton-bar short" style="display:inline-block;margin-top:8px;"></span></td></tr>
                        <tr class="skeleton-row"><td class="skeleton-cell" colspan="8"><span class="skeleton skeleton-bar" style="display:inline-block;width:68%;"></span><br><span class="skeleton skeleton-bar short" style="display:inline-block;margin-top:8px;"></span></td></tr>
                        <tr class="skeleton-row"><td class="skeleton-cell" colspan="8"><span class="skeleton skeleton-bar" style="display:inline-block;width:60%;"></span><br><span class="skeleton skeleton-bar short" style="display:inline-block;margin-top:8px;"></span></td></tr>
                    </tbody>
                </table>
                <div class="empty-state" id="emptyState" style="display:none">
                    <i class="fa fa-inbox"></i>
                    <p>暂无软件，快去发布第一个吧</p>
                    <a href="{{ boxcode_url('/user/developer/software/create') }}" class="btn btn-primary">新增软件</a>
                </div>
                <div class="retry-hint" id="retryHint">
                    数据加载失败 <button class="btn-retry" onclick="loadList(1)"><i class="fa fa-refresh"></i> 重试</button>
                </div>
            </div>

            <div class="pagination-bar" id="paginationBar"></div>
        </div>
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
        var homeBase = @json(boxcode_url());
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var platformMap = { pc: 'PC端', mobile: '移动端', web: 'Web类', other: '其他' };
        var isAuthError = false;

        function formatNum(n) {
            if (n >= 10000) return (n/10000).toFixed(1) + '万';
            if (n >= 1000) return (n/1000).toFixed(1) + 'k';
            return String(n);
        }

        function showToast(msg, type) {
            type = type || 'success';
            var t = document.createElement('div');
            t.className = 'toast toast-' + type;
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

        function removeSkeletons() {
            var rows = document.querySelectorAll('.skeleton-row');
            for (var i = 0; i < rows.length; i++) { rows[i].remove(); }
        }

        function showRetryHint() {
            document.getElementById('retryHint').style.display = 'block';
        }

        function hideRetryHint() {
            document.getElementById('retryHint').style.display = 'none';
        }

        function auditBadge(s) {
            if (s === 1) return '<span class="badge badge-success">已通过</span>';
            if (s === 2) return '<span class="badge badge-danger">已驳回</span>';
            return '<span class="badge badge-warning">待审核</span>';
        }

        function statusBadge(s) {
            return s === 1 ? '<span class="badge badge-success">上架中</span>' : '<span class="badge badge-gray">已下架</span>';
        }

        var isLoading = false;

        function loadList(page) {
            if (isLoading) return;
            isLoading = true;
            page = page || 1;
            var params = 'page=' + page + '&limit=15';
            var kw = document.getElementById('keywordInput').value.trim();
            var st = document.getElementById('statusFilter').value;
            var au = document.getElementById('auditFilter').value;
            if (kw) params += '&keyword=' + encodeURIComponent(kw);
            if (st !== '') params += '&status=' + st;
            if (au !== '') params += '&audit_status=' + au;

            hideRetryHint();
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('paginationBar').innerHTML = '';

            fetch(apiBase + '/developer/software?' + params)
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading = false;
                    removeSkeletons();
                    if (res.code !== 0) {
                        if (res.code === 401 || res.code === 403) {
                            isAuthError = true;
                            location.href = '{{ boxcode_url("/user/developer/apply") }}';
                            return;
                        }
                        showToast(res.msg || '数据加载失败', 'error');
                        showRetryHint();
                        return;
                    }
                    if (!res.data || res.data.length === 0) {
                        document.getElementById('tableBody').innerHTML = '';
                        document.getElementById('emptyState').style.display = 'block';
                        return;
                    }
                    var html = '';
                    res.data.forEach(function(item){
                        var iconHtml = item.icon
                            ? '<img src="' + item.icon + '" alt="' + item.name + '">'
                            : '<i class="fa fa-cube"></i>';
                        html += '<tr>' +
                            '<td><div class="software-cell">' +
                                '<div class="software-icon">' + iconHtml + '</div>' +
                                '<div>' +
                                    '<div class="software-name">' +
                                        '<a href="' + homeBase + '/software/' + item.slug + '" target="_blank">' + item.name + '</a>' +
                                    '</div>' +
                                    '<div class="software-meta">' + (item.has_source_code ? '含源码' : '仅成品') + '</div>' +
                                '</div>' +
                            '</div></td>' +
                            '<td>' + (platformMap[item.platform] || item.platform) + '</td>' +
                            '<td>' + (item.current_version || '-') + '</td>' +
                            '<td>' + formatNum(item.download_count) + '</td>' +
                            '<td>' + auditBadge(item.audit_status) + '</td>' +
                            '<td>' + statusBadge(item.status) + '</td>' +
                            '<td>' + (item.update_time || '-') + '</td>' +
                            '<td><div class="actions">' +
                                '<a href="{{ boxcode_url("/user/developer/software") }}/' + item.id + '/edit" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i> 编辑</a>' +
                                '<a href="{{ boxcode_url("/user/developer/software") }}/' + item.id + '/versions" class="btn btn-outline btn-sm"><i class="fa fa-history"></i> 版本</a>' +
                                '<button class="btn btn-outline btn-sm" onclick="toggleStatus(' + item.id + ', ' + item.status + ', this)"><i class="fa fa-' + (item.status === 1 ? 'toggle-off' : 'toggle-on') + '"></i> ' + (item.status === 1 ? '下架' : '上架') + '</button>' +
                            '</div></td>' +
                            '</tr>';
                    });
                    document.getElementById('tableBody').innerHTML = html;
                    renderPagination(res.current_page, res.last_page);
                })
                .catch(function(){
                    isLoading = false;
                    if (isAuthError) return;
                    removeSkeletons();
                    document.getElementById('tableBody').innerHTML = '';
                    showToast('网络异常，请检查网络后重试', 'error');
                    showRetryHint();
                });
        }

        function renderPagination(current, last) {
            var html = '';
            if (last <= 1) {
                document.getElementById('paginationBar').innerHTML = '';
                return;
            }
            // 上一页
            html += '<button class="page-btn page-nav" onclick="loadList(' + (current - 1) + ')"' + (current <= 1 ? ' disabled' : '') + ' aria-label="上一页"><i class="fa fa-angle-left"></i></button>';
            // 页码
            for (var i = 1; i <= last; i++) {
                html += '<button class="page-btn' + (i === current ? ' active' : '') + '" onclick="loadList(' + i + ')"' + (i === current ? ' aria-current="page"' : '') + ' aria-label="第' + i + '页">' + i + '</button>';
            }
            // 下一页
            html += '<button class="page-btn page-nav" onclick="loadList(' + (current + 1) + ')"' + (current >= last ? ' disabled' : '') + ' aria-label="下一页"><i class="fa fa-angle-right"></i></button>';
            document.getElementById('paginationBar').innerHTML = html;
        }

        window.toggleStatus = function(id, currentStatus, btn) {
            if (btn.disabled) return;
            var actionText = currentStatus === 1 ? '下架' : '上架';
            showConfirm('确定要' + actionText + '该软件吗？', { title: actionText + '软件', okText: actionText }).then(function(confirmed) {
                if (!confirmed) return;
            btn.disabled = true;
            var originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> 处理中...';

            fetch(apiBase + '/developer/software/' + id + '/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                if (res.code !== 0) { showToast(res.msg || '操作失败', 'error'); return; }
                showToast(res.msg || actionText + '成功');
                loadList(document.querySelector('.page-btn.active') ? parseInt(document.querySelector('.page-btn.active').textContent) || 1 : 1);
            })
            .catch(function(){
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showToast('网络异常，请重试', 'error');
            });
            });
        };

        loadList(1);
    })();
    </script>
</body>
</html>