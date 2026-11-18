<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>通知中心 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="系统通知与消息中心">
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
        .user-stat .num.has-unread { color: var(--danger); }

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

        /* 工具栏 */
        .toolbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px; flex-wrap: wrap; gap: 12px;
        }
        .toolbar-left { display: flex; align-items: center; gap: 8px; }
        .toolbar-right { display: flex; align-items: center; gap: 8px; }
        .filter-btn {
            padding: 6px 14px; font-size: 13px; font-weight: 500;
            border-radius: var(--radius-full); border: 1px solid var(--border);
            background: var(--bg); color: var(--text-secondary);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur); cursor: pointer;
        }
        .filter-btn:hover { border-color: var(--primary); color: var(--primary); }
        .filter-btn.active { background: var(--primary); color: var(--bg); border-color: var(--primary); }
        .type-select {
            padding: 6px 12px; font-size: 13px; border-radius: var(--radius-full);
            border: 1px solid var(--border); background: var(--bg);
            color: var(--text-secondary); cursor: pointer; outline: none;
        }
        .type-select:focus { border-color: var(--primary); }
        .mark-all-btn {
            padding: 6px 16px; font-size: 13px; font-weight: 500;
            border-radius: var(--radius-full); border: 1px solid var(--primary);
            background: var(--bg); color: var(--primary);
            transition: background-color var(--dur), color var(--dur); cursor: pointer;
        }
        .mark-all-btn:hover { background: var(--primary); color: var(--bg); }
        .mark-all-btn:disabled { opacity: .5; pointer-events: none; }

        /* 偏好设置按钮 */
        .prefs-btn {
            padding: 6px 16px; font-size: 13px; font-weight: 500;
            border-radius: var(--radius-full); border: 1px solid var(--border);
            background: var(--bg); color: var(--text-secondary);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur); cursor: pointer;
        }
        .prefs-btn:hover { border-color: var(--primary); color: var(--primary); }
        .prefs-btn i { margin-right: 4px; }

        /* 模态框 */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 9998;
            background: rgba(15,23,42,.5); display: flex;
            align-items: center; justify-content: center;
            opacity: 0; visibility: hidden;
            transition: opacity var(--dur), visibility var(--dur);
        }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-dialog {
            background: var(--bg); border-radius: var(--radius-lg);
            width: 440px; max-width: 92vw; max-height: 80vh;
            box-shadow: var(--shadow-lg); overflow-y: auto;
            transform: translateY(12px); transition: transform var(--dur) var(--ease-out);
        }
        .modal-overlay.active .modal-dialog { transform: translateY(0); }
        .modal-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 24px 0;
        }
        .modal-header h3 { font-size: 17px; font-weight: 700; color: var(--text); }
        .modal-close {
            width: 32px; height: 32px; border-radius: var(--radius);
            border: none; background: var(--bg-muted); color: var(--text-third);
            font-size: 16px; display: flex; align-items: center; justify-content: center;
            transition: background-color var(--dur), color var(--dur); cursor: pointer;
        }
        .modal-close:hover { background: var(--danger-light); color: var(--danger); }
        .modal-body { padding: 20px 24px; }
        .modal-footer {
            display: flex; align-items: center; justify-content: flex-end;
            gap: 8px; padding: 0 24px 20px;
        }

        /* 偏好开关 */
        .pref-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 0; border-bottom: 1px solid var(--border);
        }
        .pref-item:last-child { border-bottom: none; }
        .pref-item-left { flex: 1; min-width: 0; }
        .pref-item-name { font-size: 14px; font-weight: 600; color: var(--text); }
        .pref-item-desc { font-size: 12px; color: var(--text-third); margin-top: 2px; }
        .toggle-switch {
            position: relative; width: 44px; height: 24px;
            flex-shrink: 0; cursor: pointer;
        }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; inset: 0;
            background: #cbd5e1; border-radius: 24px;
            transition: background var(--dur);
        }
        .toggle-slider::before {
            content: ''; position: absolute; top: 2px; left: 2px;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--bg); transition: transform var(--dur);
            box-shadow: 0 1px 3px rgba(0,0,0,.15);
        }
        .toggle-switch input:checked + .toggle-slider { background: var(--primary); }
        .toggle-switch input:checked + .toggle-slider::before { transform: translateX(20px); }
        .toggle-switch input:focus-visible + .toggle-slider { box-shadow: 0 0 0 3px rgba(var(--primary-rgb),.25); }

        /* 邮件通知区域 */
        .email-prefs-section {
            margin-top: 8px; padding-top: 8px;
            border-top: 1px dashed var(--border);
        }
        .email-prefs-section .pref-item { border-bottom: none; padding-bottom: 0; }

        /* 保存按钮 */
        .save-btn {
            padding: 8px 24px; font-size: 14px; font-weight: 600;
            border-radius: var(--radius-full); border: none;
            background: var(--primary); color: var(--bg);
            transition: background var(--dur); cursor: pointer;
        }
        .save-btn:hover { background: var(--primary-dark); }
        .save-btn:disabled { opacity: .6; pointer-events: none; }
        .cancel-btn {
            padding: 8px 20px; font-size: 14px; font-weight: 500;
            border-radius: var(--radius-full); border: 1px solid var(--border);
            background: var(--bg); color: var(--text-secondary);
            transition: background-color var(--dur), color var(--dur), border-color var(--dur); cursor: pointer;
        }
        .cancel-btn:hover { border-color: var(--text-third); }

        /* 通知列表 */
        .notif-list { display: flex; flex-direction: column; gap: 0; }
        .notif-item {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 16px 20px; background: var(--bg);
            border: 1px solid var(--border); border-bottom: none;
            transition: background var(--dur); position: relative;
        }
        .notif-item:first-child { border-radius: var(--radius) var(--radius) 0 0; }
        .notif-item:last-child { border-radius: 0 0 var(--radius) var(--radius); border-bottom: 1px solid var(--border); }
        .notif-item:first-child:last-child { border-radius: var(--radius); }
        .notif-item:hover { background: var(--primary-lighter); }
        .notif-item.unread { background: var(--primary-lighter); border-left: 3px solid var(--primary); }
        .notif-item.unread:hover { background: var(--primary-light); }

        .notif-icon {
            width: 40px; height: 40px; border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 18px;
        }
        .notif-icon.type-audit { background: #dbeafe; color: #2563eb; }
        .notif-icon.type-update { background: #dcfce7; color: #16a34a; }
        .notif-icon.type-announcement { background: #fef3c7; color: #f59e0b; }
        .notif-icon.type-comment { background: #ede9fe; color: #7c3aed; }
        .notif-icon.type-report { background: #fee2e2; color: #dc2626; }
        .notif-icon.type-dev { background: #fce7f3; color: #db2777; }
        .notif-icon.type-takedown { background: #fff7ed; color: #ea580c; }

        .notif-body { flex: 1; min-width: 0; }
        .notif-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; gap: 8px; }
        .notif-title { font-size: 15px; font-weight: 600; color: var(--text); }
        .notif-title a { color: var(--primary); }
        .notif-title a:hover { text-decoration: underline; }
        .notif-meta { font-size: 12px; color: var(--text-light); white-space: nowrap; }
        .notif-content { font-size: 13px; color: var(--text-secondary); line-height: 1.5; }
        .notif-actions { display: flex; align-items: center; gap: 12px; margin-top: 8px; }
        .notif-action {
            font-size: 12px; color: var(--text-third); background: none; border: none;
            cursor: pointer; padding: 2px 0; transition: color var(--dur);
        }
        .notif-action:hover { color: var(--primary); }
        .notif-action.danger:hover { color: var(--danger); }

        /* 空状态 */
        .empty-state { text-align: center; padding: 80px 20px; }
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

        @media (max-width: 768px) {
            .header { backdrop-filter: none; background: var(--bg); }
            .header-nav { display: none; }
            .user-hero { padding: 24px 0; }
            .user-hero-inner { flex-direction: column; gap: 16px; }
            .user-hero-stats { gap: 20px; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .notif-item { padding: 14px 16px; }
            .notif-header { flex-direction: column; align-items: flex-start; }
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
                    <span>通知中心</span>
                </div>
            </div>
        </div>

        {{-- 用户中心头部 --}}
        <section class="user-hero">
            <div class="container">
                <div class="user-hero-inner">
                    <div class="user-hero-info">
                        <h1>通知中心</h1>
                        <p>系统通知、审核结果、软件更新等消息汇总</p>
                    </div>
                    <div class="user-hero-stats">
                        <div class="user-stat">
                            <div class="num" id="unreadCount">-</div>
                            <div class="label">未读通知</div>
                        </div>
                        <div class="user-stat">
                            <div class="num" id="totalCount">-</div>
                            <div class="label">全部通知</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tab 导航 --}}
        <nav class="user-tabs">
            <div class="container">
                <div class="user-tabs-inner">
                    <a href="{{ boxcode_url('/user/favorites') }}" class="user-tab"><i class="fa fa-heart"></i> 收藏列表</a>
                    <a href="{{ boxcode_url('/user/comments') }}" class="user-tab"><i class="fa fa-comments"></i> 我的评论</a>
                    <a href="{{ boxcode_url('/user/notifications') }}" class="user-tab active"><i class="fa fa-bell"></i> 通知中心 <span class="badge" id="tabBadge" style="display:none;">0</span></a>
                    <a href="{{ boxcode_url('/user/developer/apply') }}" class="user-tab"><i class="fa fa-user-circle-o"></i> 开发者入驻</a>
                </div>
            </div>
        </nav>

        {{-- 通知列表 --}}
        <section class="section">
            <div class="container">
                {{-- 工具栏 --}}
                <div class="toolbar">
                    <div class="toolbar-left">
                        <button class="filter-btn active" data-filter="all" onclick="setReadFilter('all')">全部</button>
                        <button class="filter-btn" data-filter="unread" onclick="setReadFilter('unread')">未读</button>
                        <select class="type-select" id="typeFilter" onchange="setTypeFilter(this.value)">
                            <option value="">全部类型</option>
                            <option value="1">审核结果</option>
                            <option value="2">软件更新</option>
                            <option value="3">系统公告</option>
                            <option value="4">评论回复</option>
                            <option value="5">举报处理</option>
                            <option value="6">入驻审核</option>
                            <option value="7">版本下架</option>
                        </select>
                    </div>
                    <div class="toolbar-right">
                        <button class="prefs-btn" onclick="openPrefs()" title="通知偏好设置">
                            <i class="fa fa-cog"></i> 偏好设置
                        </button>
                        <button class="mark-all-btn" id="markAllBtn" onclick="markAllRead()">
                            <i class="fa fa-check-double"></i> 全部已读
                        </button>
                    </div>
                </div>

                {{-- 通知列表 --}}
                <div class="notif-list" id="notifList">
                    {{-- 骨架屏占位 --}}
                </div>
                <div class="pagination-bar" id="paginationBar"></div>
            </div>
        </section>
    </main>

    {{-- 通知偏好设置弹窗 --}}
    <div class="modal-overlay" id="prefsModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3><i class="fa fa-cog"></i> 通知偏好设置</h3>
                <button class="modal-close" onclick="closePrefs()" aria-label="关闭">&times;</button>
            </div>
            <div class="modal-body" id="prefsBody">
                <div class="skeleton" style="height:48px;margin-bottom:12px;"></div>
                <div class="skeleton" style="height:48px;margin-bottom:12px;"></div>
                <div class="skeleton" style="height:48px;margin-bottom:12px;"></div>
            </div>
            <div class="modal-footer">
                <button class="cancel-btn" onclick="closePrefs()">取消</button>
                <button class="save-btn" id="savePrefsBtn" onclick="savePrefs()">保存设置</button>
            </div>
        </div>
    </div>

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
        var currentReadFilter = 'all';
        var currentTypeFilter = '';
        var currentPage = 1;

        // 通知类型图标映射
        var typeIcons = {
            1: { icon: 'fa-check-circle', cls: 'type-audit' },
            2: { icon: 'fa-arrow-circle-up', cls: 'type-update' },
            3: { icon: 'fa-bullhorn', cls: 'type-announcement' },
            4: { icon: 'fa-comment-o', cls: 'type-comment' },
            5: { icon: 'fa-flag', cls: 'type-report' },
            6: { icon: 'fa-user-plus', cls: 'type-dev' },
            7: { icon: 'fa-ban', cls: 'type-takedown' }
        };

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

        function timeAgo(dateStr) {
            if (!dateStr) return '';
            var now = new Date();
            var past = new Date(dateStr.replace(/-/g, '/'));
            var diff = Math.floor((now - past) / 1000);
            if (diff < 60) return '刚刚';
            if (diff < 3600) return Math.floor(diff / 60) + '分钟前';
            if (diff < 86400) return Math.floor(diff / 3600) + '小时前';
            if (diff < 2592000) return Math.floor(diff / 86400) + '天前';
            return dateStr.slice(0, 10);
        }

        function renderNotifItem(item) {
            var ti = typeIcons[item.type] || { icon: 'fa-bell-o', cls: 'type-audit' };
            var unreadCls = item.is_read ? '' : ' unread';
            var dotHtml = !item.is_read ? '<span style="width:8px;height:8px;background:var(--danger);border-radius:50%;display:inline-block;margin-right:6px;flex-shrink:0;" title="未读"></span>' : '';
            var actionsHtml = !item.is_read
                ? '<div class="notif-actions"><button class="notif-action" onclick="markRead(' + item.id + ')"><i class="fa fa-check"></i> 标记已读</button><button class="notif-action danger" onclick="delNotif(' + item.id + ')"><i class="fa fa-trash-o"></i> 删除</button></div>'
                : '<div class="notif-actions"><button class="notif-action danger" onclick="delNotif(' + item.id + ')"><i class="fa fa-trash-o"></i> 删除</button></div>';

            return '<div class="notif-item' + unreadCls + '" id="notif-' + item.id + '">' +
                '<div class="notif-icon ' + ti.cls + '"><i class="fa ' + ti.icon + '"></i></div>' +
                '<div class="notif-body">' +
                    '<div class="notif-header">' +
                        '<div class="notif-title">' + dotHtml + item.title + '</div>' +
                        '<div class="notif-meta">' + timeAgo(item.create_time) + '</div>' +
                    '</div>' +
                    '<div class="notif-content">' + (item.content || '') + '</div>' +
                    actionsHtml +
                '</div>' +
            '</div>';
        }

        function renderSkeleton() {
            var html = '';
            for (var i = 0; i < 5; i++) {
                html += '<div class="notif-item"><div class="notif-icon"><div class="skeleton" style="width:40px;height:40px;"></div></div><div class="notif-body"><div class="skeleton" style="height:24px;margin-bottom:8px;"></div><div class="skeleton" style="height:18px;"></div></div></div>';
            }
            return html;
        }

        function renderPagination(currentPage, lastPage, total) {
            if (lastPage <= 1) return '<span>共 ' + total + ' 条通知</span>';
            var html = '<span>共 ' + total + ' 条通知</span>';
            if (currentPage > 1) {
                html += '<a href="javascript:;" onclick="goPage(' + (currentPage - 1) + ')" aria-label="上一页"><i class="fa fa-angle-left"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-left"></i></span>';
            }
            var start = Math.max(1, currentPage - 2);
            var end = Math.min(lastPage, currentPage + 2);
            if (start > 1) {
                html += '<a href="javascript:;" onclick="goPage(1)" aria-label="第1页">1</a>';
                if (start > 2) html += '<span class="disabled">...</span>';
            }
            for (var p = start; p <= end; p++) {
                if (p === currentPage) {
                    html += '<span class="active" aria-current="page">' + p + '</span>';
                } else {
                    html += '<a href="javascript:;" onclick="goPage(' + p + ')" aria-label="第' + p + '页">' + p + '</a>';
                }
            }
            if (end < lastPage) {
                if (end < lastPage - 1) html += '<span class="disabled">...</span>';
                html += '<a href="javascript:;" onclick="goPage(' + lastPage + ')" aria-label="第' + lastPage + '页">' + lastPage + '</a>';
            }
            if (currentPage < lastPage) {
                html += '<a href="javascript:;" onclick="goPage(' + (currentPage + 1) + ')" aria-label="下一页"><i class="fa fa-angle-right"></i></a>';
            } else {
                html += '<span class="disabled"><i class="fa fa-angle-right"></i></span>';
            }
            return html;
        }

        var isLoading = false;

        function loadNotifications() {
            if (isLoading) return;
            isLoading = true;
            var list = document.getElementById('notifList');
            var paginationBar = document.getElementById('paginationBar');
            list.innerHTML = renderSkeleton();

            var params = '?page=' + currentPage + '&limit=20';
            if (currentReadFilter === 'unread') params += '&is_read=0';
            if (currentTypeFilter) params += '&type=' + currentTypeFilter;

            fetch(apiBase + '/notifications' + params)
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isLoading = false;
                    if (res.code === 0 && res.data && res.data.length) {
                        list.innerHTML = res.data.map(renderNotifItem).join('');
                        paginationBar.innerHTML = renderPagination(res.current_page, res.last_page, res.total);
                        document.getElementById('totalCount').textContent = res.total;
                        updateUnreadBadge();
                    } else {
                        list.innerHTML = '<div class="empty-state"><i class="fa fa-bell-o"></i><p>暂无通知</p><div class="empty-action"><a href="' + homeBase + '">去发现好软件</a></div></div>';
                        paginationBar.innerHTML = '';
                        document.getElementById('totalCount').textContent = '0';
                        document.getElementById('unreadCount').textContent = '0';
                        document.getElementById('tabBadge').style.display = 'none';
                        document.getElementById('markAllBtn').disabled = true;
                    }
                })
                .catch(function(){
                    isLoading = false;
                    list.innerHTML = '<div class="empty-state"><i class="fa fa-exclamation-circle"></i><p>加载失败，请刷新页面重试</p></div>';
                });
        }

        function updateUnreadBadge() {
            fetch(apiBase + '/notifications/unread-count')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data) {
                        var count = res.data.count || 0;
                        var badge = document.getElementById('tabBadge');
                        var unreadEl = document.getElementById('unreadCount');
                        var markBtn = document.getElementById('markAllBtn');
                        unreadEl.textContent = count;
                        if (count > 0) {
                            badge.textContent = count > 99 ? '99+' : count;
                            badge.style.display = 'inline-block';
                            unreadEl.classList.add('has-unread');
                            markBtn.disabled = false;
                        } else {
                            badge.style.display = 'none';
                            unreadEl.classList.remove('has-unread');
                            markBtn.disabled = true;
                        }
                    }
                });
        }

        window.setReadFilter = function(filter) {
            currentReadFilter = filter;
            currentPage = 1;
            document.querySelectorAll('.filter-btn').forEach(function(btn){
                btn.classList.toggle('active', btn.getAttribute('data-filter') === filter);
            });
            loadNotifications();
        };

        window.setTypeFilter = function(type) {
            currentTypeFilter = type;
            currentPage = 1;
            loadNotifications();
        };

        window.goPage = function(page) {
            currentPage = page;
            loadNotifications();
            window.scrollTo({ top: document.getElementById('notifList').offsetTop - 100, behavior: 'smooth' });
        };

        window.markRead = function(id) {
            fetch(apiBase + '/notifications/' + id + '/read', {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0) {
                        var item = document.getElementById('notif-' + id);
                        if (item) {
                            item.classList.remove('unread');
                            var dot = item.querySelector('.notif-title span');
                            if (dot) dot.remove();
                            var actions = item.querySelector('.notif-actions');
                            if (actions) {
                                actions.innerHTML = '<button class="notif-action danger" onclick="delNotif(' + id + ')"><i class="fa fa-trash-o"></i> 删除</button>';
                            }
                        }
                        updateUnreadBadge();
                    }
                });
        };

        window.markAllRead = function() {
            var btn = document.getElementById('markAllBtn');
            if (btn.disabled) return;
            showConfirm('确定将所有未读通知标记为已读吗？', { title: '全部标记已读', okText: '标记已读' }).then(function(confirmed) {
                if (!confirmed) return;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> 处理中...';

            fetch(apiBase + '/notifications/read-all', {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0) {
                        showToast('已全部标记已读', 'success');
                        loadNotifications();
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fa fa-check-double"></i> 全部已读';
                        showToast(res.msg || '操作失败', 'error');
                    }
                })
                .catch(function(){
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-check-double"></i> 全部已读';
                    showToast('网络异常，请稍后重试', 'error');
                });
            });
        };

        window.delNotif = function(id) {
            showConfirm('确定删除该通知吗？', { title: '删除通知', okText: '删除' }).then(function(confirmed) {
                if (!confirmed) return;
            fetch(apiBase + '/notifications/' + id, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0) {
                        var item = document.getElementById('notif-' + id);
                        if (item) {
                            item.style.transition = 'all 0.3s ease';
                            item.style.opacity = '0';
                            item.style.transform = 'translateX(20px)';
                            setTimeout(function(){
                                item.remove();
                                // 检查是否清空
                                var list = document.getElementById('notifList');
                                if (list && list.querySelectorAll('.notif-item').length === 0) {
                                    list.innerHTML = '<div class="empty-state"><i class="fa fa-bell-o"></i><p>暂无通知</p><div class="empty-action"><a href="' + homeBase + '">去发现好软件</a></div></div>';
                                    document.getElementById('paginationBar').innerHTML = '';
                                }
                            }, 300);
                        }
                        updateUnreadBadge();
                        showToast('已删除', 'success');
                    } else {
                        showToast(res.msg || '操作失败', 'error');
                    }
                });
            });
        };

        // 初始加载
        loadNotifications();

        // ========== 通知偏好设置 ==========
        var currentPrefs = {};

        // 类型图标
        var typeIconsForPrefs = {
            1: { icon: 'fa-check-circle', cls: 'type-audit' },
            2: { icon: 'fa-arrow-circle-up', cls: 'type-update' },
            3: { icon: 'fa-bullhorn', cls: 'type-announcement' },
            4: { icon: 'fa-comment-o', cls: 'type-comment' },
            5: { icon: 'fa-flag', cls: 'type-report' },
            6: { icon: 'fa-user-plus', cls: 'type-dev' },
            7: { icon: 'fa-ban', cls: 'type-takedown' }
        };

        window.openPrefs = function() {
            var overlay = document.getElementById('prefsModal');
            overlay.classList.add('active');
            loadPrefs();
        };

        window.closePrefs = function() {
            document.getElementById('prefsModal').classList.remove('active');
        };

        // 点击遮罩关闭
        document.getElementById('prefsModal').addEventListener('click', function(e) {
            if (e.target === this) closePrefs();
        });

        // ESC 关闭
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePrefs();
        });

        function loadPrefs() {
            fetch(apiBase + '/notification-prefs')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0 && res.data) {
                        currentPrefs = res.data.prefs || {};
                        var emailNotify = res.data.email_notify || false;
                        var types = res.data.types || [];
                        renderPrefsForm(types, currentPrefs, emailNotify);
                    }
                })
                .catch(function(){
                    document.getElementById('prefsBody').innerHTML = '<p style="text-align:center;color:var(--text-third);padding:20px;">加载失败，请稍后重试</p>';
                });
        }

        function renderPrefsForm(types, prefs, emailNotify) {
            var html = '';
            for (var i = 0; i < types.length; i++) {
                var t = types[i];
                var iconData = typeIconsForPrefs[t.type] || { icon: 'fa-bell-o', cls: 'type-audit' };
                var enabled = prefs[t.type] !== undefined ? prefs[t.type] : true;
                var checked = enabled ? ' checked' : '';
                html += '<div class="pref-item">' +
                    '<div class="pref-item-left">' +
                        '<div class="pref-item-name"><i class="fa ' + iconData.icon + '" style="margin-right:6px;color:var(--primary);"></i> ' + t.name + '</div>' +
                        '<div class="pref-item-desc">' + t.desc + '</div>' +
                    '</div>' +
                    '<label class="toggle-switch">' +
                        '<input type="checkbox" data-type="' + t.type + '"' + checked + ' onchange="togglePref(this)">' +
                        '<span class="toggle-slider"></span>' +
                    '</label>' +
                '</div>';
            }
            // 邮件通知开关
            html += '<div class="email-prefs-section">' +
                '<div class="pref-item">' +
                    '<div class="pref-item-left">' +
                        '<div class="pref-item-name"><i class="fa fa-envelope-o" style="margin-right:6px;color:var(--accent);"></i> 邮件通知</div>' +
                        '<div class="pref-item-desc">重要通知同时发送邮件提醒（需先绑定邮箱）</div>' +
                    '</div>' +
                    '<label class="toggle-switch">' +
                        '<input type="checkbox" id="emailNotifyToggle"' + (emailNotify ? ' checked' : '') + ' onchange="toggleEmailNotify(this)">' +
                        '<span class="toggle-slider"></span>' +
                    '</label>' +
                '</div>' +
            '</div>';
            document.getElementById('prefsBody').innerHTML = html;
        }

        window.togglePref = function(el) {
            var type = el.getAttribute('data-type');
            currentPrefs[type] = el.checked;
        };

        window.toggleEmailNotify = function(el) {
            // email_notify 状态在 savePrefs 时读取
        };

        window.savePrefs = function() {
            var btn = document.getElementById('savePrefsBtn');
            var emailNotify = document.getElementById('emailNotifyToggle');
            var emailVal = emailNotify ? emailNotify.checked : false;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> 保存中...';

            fetch(apiBase + '/notification-prefs', {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ prefs: currentPrefs, email_notify: emailVal })
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0) {
                        showToast('偏好设置已保存', 'success');
                        closePrefs();
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = '保存设置';
                        showToast(res.msg || '保存失败', 'error');
                    }
                })
                .catch(function(){
                    btn.disabled = false;
                    btn.innerHTML = '保存设置';
                    showToast('网络异常，请稍后重试', 'error');
                });
        };
    })();
    </script>
</body>
</html>