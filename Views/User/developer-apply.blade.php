<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>开发者入驻 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="申请成为盒码平台入驻开发者">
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
            --ease-out: cubic-bezier(.16,1,.3,1);
            --dur: .28s;
            --max-width: 1200px;
            --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95);
            --purple-light: #ede9fe;
            --text-footer: rgba(255,255,255,.6);
            --border-footer: rgba(255,255,255,.1);
            --notice-border: #fde68a;
            --notice-text: #92400e;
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
        .header-nav a { font-size: 14px; color: var(--text-secondary); transition: color var(--dur); font-weight: 500; }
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

        /* ========== 状态提示卡片 ========== */
        .status-card {
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 32px; text-align: center;
            margin-bottom: 24px;
        }
        .status-card-icon { font-size: 48px; margin-bottom: 12px; }
        .status-card-icon.pending { color: var(--warning); }
        .status-card-icon.approved { color: var(--success); }
        .status-card-icon.rejected { color: var(--danger); }
        .status-card-title { font-size: 18px; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .status-card-desc { font-size: 14px; color: var(--text-third); margin-bottom: 4px; }

        /* ========== 表单区域 ========== */
        .section { padding: 32px 0; }
        .form-container {
            max-width: 640px; margin: 0 auto;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 32px;
        }
        .form-title {
            font-size: 18px; font-weight: 700; color: var(--text);
            margin-bottom: 8px;
        }
        .form-desc { font-size: 13px; color: var(--text-third); margin-bottom: 24px; line-height: 1.6; }

        /* 开发者类型选择 */
        .type-selector { display: flex; gap: 12px; margin-bottom: 24px; }
        .type-option {
            flex: 1; padding: 20px 16px;
            border: 2px solid var(--border); border-radius: var(--radius-lg);
            text-align: center; cursor: pointer;
            transition: opacity var(--dur), transform var(--dur), box-shadow var(--dur);
        }
        button.type-option {
            background: var(--bg); font-family: inherit; font-size: inherit;
            color: inherit; line-height: inherit; outline: none;
        }
        .type-option:hover { border-color: var(--primary-light); background: var(--primary-lighter); }
        .type-option.selected { border-color: var(--primary); background: var(--primary-lighter); }
        .type-option i { font-size: 32px; color: var(--primary); margin-bottom: 8px; display: block; }
        .type-option .type-name { font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
        .type-option .type-desc { font-size: 12px; color: var(--text-third); }

        /* 表单字段 */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block; font-size: 13px; font-weight: 500;
            color: var(--text-secondary); margin-bottom: 6px;
        }
        .form-group label .required { color: var(--danger); margin-left: 2px; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 10px 14px;
            border: 1px solid var(--border); border-radius: var(--radius);
            font-size: 14px; color: var(--text); font-family: inherit;
            transition: border-color var(--dur); outline: none;
            background: var(--bg);
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb),.1);
        }
        .form-group input::placeholder, .form-group textarea::placeholder { color: var(--text-light); }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .form-group .hint { font-size: 12px; color: var(--text-light); margin-top: 4px; }
        .form-group .error-msg { font-size: 12px; color: var(--danger); margin-top: 4px; display: none; }

        .form-row { display: flex; gap: 16px; }
        .form-row .form-group { flex: 1; }

        /* 申请须知 */
        .notice-box {
            background: var(--warning-light); border: 1px solid var(--notice-border);
            border-radius: var(--radius); padding: 16px;
            margin-bottom: 24px; font-size: 13px; color: var(--notice-text);
            line-height: 1.7;
        }
        .notice-box i { color: var(--warning); margin-right: 6px; }
        .notice-box ul { margin: 6px 0 0 18px; list-style: disc; }

        .form-submit {
            width: 100%; padding: 12px;
            background: var(--primary); color: var(--bg); border: none;
            border-radius: var(--radius); font-size: 15px; font-weight: 600;
            transition: background var(--dur);
        }
        .form-submit:hover { background: var(--primary-dark); }
        .form-submit:disabled { background: var(--text-light); cursor: not-allowed; }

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
            .type-selector { flex-direction: column; }
            .form-row { flex-direction: column; }
            .form-container { padding: 20px; }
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
                    <span>开发者入驻</span>
                </div>
            </div>
        </div>

        {{-- 用户中心头部 --}}
        <section class="user-hero">
            <div class="container">
                <div class="user-hero-inner">
                    <div class="user-hero-info">
                        <h1>开发者入驻</h1>
                        <p>成为入驻开发者，自主上架与管理软件成品及源码</p>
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
                    <a href="{{ boxcode_url('/user/developer/apply') }}" class="user-tab active"><i class="fa fa-user-circle-o"></i> 开发者入驻</a>
                </div>
            </div>
        </nav>

        {{-- 内容区 --}}
        <section class="section">
            <div class="container">
                {{-- 状态提示区 --}}
                <div id="statusArea"></div>

                {{-- 申请表单 --}}
                <div class="form-container" id="applyForm" style="display:none;">
                    <h2 class="form-title">提交入驻申请</h2>
                    <p class="form-desc">请如实填写以下信息，我们将在 <strong>1-3 个工作日</strong>内审核您的入驻申请。</p>

                    {{-- 申请须知 --}}
                    <div class="notice-box">
                        <p><i class="fa fa-info-circle"></i><strong>申请条件：</strong></p>
                        <ul>
                            <li>账号注册满 7 天</li>
                            <li>已通过实名认证</li>
                            <li>无违规记录</li>
                            <li>个人开发者需提供真实姓名与身份证号</li>
                            <li>企业开发者需提供营业执照信息</li>
                        </ul>
                    </div>

                    {{-- 开发者类型 --}}
                    <div class="form-group">
                        <label>开发者类型 <span class="required">*</span></label>
                        <div class="type-selector">
                            <button type="button" class="type-option selected" data-type="1" onclick="selectType(1, this)">
                                <i class="fa fa-user"></i>
                                <div class="type-name">个人开发者</div>
                                <div class="type-desc">适合独立开发者</div>
                            </button>
                            <button type="button" class="type-option" data-type="2" onclick="selectType(2, this)">
                                <i class="fa fa-building"></i>
                                <div class="type-name">企业开发者</div>
                                <div class="type-desc">适合企业团队</div>
                            </button>
                        </div>
                    </div>

                    {{-- 基本信息 --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label>开发者标识 <span class="required">*</span></label>
                            <input type="text" id="identifier" placeholder="英文字母+数字，如 mydev" maxlength="100">
                            <p class="hint">用于生成开发者主页地址，确定后不可修改</p>
                            <p class="error-msg" id="identifierErr"></p>
                        </div>
                        <div class="form-group">
                            <label>显示名称 <span class="required">*</span></label>
                            <input type="text" id="name" placeholder="开发者或团队名称" maxlength="100">
                            <p class="error-msg" id="nameErr"></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>标语</label>
                        <input type="text" id="slogan" placeholder="一句简短的口号或简介" maxlength="200">
                    </div>

                    <div class="form-group">
                        <label>详细介绍</label>
                        <textarea id="introduction" placeholder="介绍您或团队的技术背景、擅长领域、过往作品等" maxlength="2000"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>联系邮箱</label>
                            <input type="email" id="email" placeholder="用于接收审核结果通知" maxlength="100">
                        </div>
                        <div class="form-group">
                            <label>微信号</label>
                            <input type="text" id="wechat" placeholder="选填" maxlength="100">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>个人网站</label>
                            <input type="text" id="website" placeholder="https://" maxlength="300">
                        </div>
                        <div class="form-group">
                            <label>GitHub</label>
                            <input type="text" id="github" placeholder="github.com/username" maxlength="200">
                        </div>
                    </div>

                    {{-- 个人开发者字段 --}}
                    <div id="personalFields">
                        <div class="form-row">
                            <div class="form-group">
                                <label>真实姓名 <span class="required">*</span></label>
                                <input type="text" id="realName" placeholder="与身份证一致的真实姓名" maxlength="50">
                                <p class="error-msg" id="realNameErr"></p>
                            </div>
                            <div class="form-group">
                                <label>身份证号 <span class="required">*</span></label>
                                <input type="text" id="idCard" placeholder="18位身份证号码" maxlength="18">
                                <p class="hint">仅用于实名认证，严格保密</p>
                                <p class="error-msg" id="idCardErr"></p>
                            </div>
                        </div>
                    </div>

                    {{-- 企业开发者字段 --}}
                    <div id="enterpriseFields" style="display:none;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>企业名称 <span class="required">*</span></label>
                                <input type="text" id="enterpriseName" placeholder="营业执照上的企业全称" maxlength="200">
                                <p class="error-msg" id="enterpriseNameErr"></p>
                            </div>
                            <div class="form-group">
                                <label>营业执照号 <span class="required">*</span></label>
                                <input type="text" id="enterpriseLicense" placeholder="统一社会信用代码" maxlength="200">
                                <p class="error-msg" id="enterpriseLicenseErr"></p>
                            </div>
                        </div>
                    </div>

                    <button class="form-submit" id="submitBtn" onclick="submitApply()">提交申请</button>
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
            </div>
            <p class="footer-copyright">&copy; {{ date('Y') }} {{ config('apps.niuren.boxcode.site_name', '盒码') }}. All rights reserved.</p>
        </div>
    </footer>

    <script>
    (function(){
        var apiBase = '/api/user/niuren/boxcode/v1';
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var currentType = 1;
        var isSubmitting = false;

        function showToast(msg, type) {
            var old = document.querySelector('.toast');
            if (old) { old.remove(); }
            var t = document.createElement('div');
            t.className = 'toast toast-' + (type || 'success');
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(function(){ t.remove(); }, 3000);
        }

        function validateSearch(form, inputEl) {
            var q = inputEl.value.trim();
            if (!q) { showToast('请输入搜索关键词', 'warning'); return false; }
            if (q.length < 2) { showToast('搜索关键词至少2个字符', 'warning'); return false; }
            return true;
        }

        function selectType(type, el) {
            currentType = type;
            document.querySelectorAll('.type-option').forEach(function(o){ o.classList.remove('selected'); });
            el.classList.add('selected');
            document.getElementById('personalFields').style.display = type === 1 ? 'block' : 'none';
            document.getElementById('enterpriseFields').style.display = type === 2 ? 'block' : 'none';
        }

        function renderStatus(status, data) {
            var area = document.getElementById('statusArea');
            var form = document.getElementById('applyForm');

            if (status === 'approved') {
                area.innerHTML = '<div class="status-card">' +
                    '<div class="status-card-icon approved"><i class="fa fa-check-circle"></i></div>' +
                    '<div class="status-card-title">恭喜！您已是入驻开发者</div>' +
                    '<div class="status-card-desc">开发者名称：' + (data.developer ? data.developer.name : '') + '</div>' +
                    '<div class="status-card-desc">可前往后台管理中心上架与管理您的软件</div>' +
                '</div>';
                form.style.display = 'none';
            } else if (status === 'pending') {
                area.innerHTML = '<div class="status-card">' +
                    '<div class="status-card-icon pending"><i class="fa fa-clock-o"></i></div>' +
                    '<div class="status-card-title">入驻申请审核中</div>' +
                    '<div class="status-card-desc">提交时间：' + (data.create_time || '') + '</div>' +
                    '<div class="status-card-desc">我们将在 1-3 个工作日内完成审核，请耐心等待</div>' +
                '</div>';
                form.style.display = 'none';
            } else if (status === 'rejected') {
                area.innerHTML = '<div class="status-card">' +
                    '<div class="status-card-icon rejected"><i class="fa fa-times-circle"></i></div>' +
                    '<div class="status-card-title">入驻申请未通过</div>' +
                    '<div class="status-card-desc">驳回原因：' + (data.review_remark || '未提供原因') + '</div>' +
                    '<div class="status-card-desc">您可以修改信息后重新提交申请</div>' +
                '</div>';
                form.style.display = 'block';
            } else {
                area.innerHTML = '';
                form.style.display = 'block';
            }
        }

        function clearErrors() {
            document.querySelectorAll('.error-msg').forEach(function(el){ el.style.display = 'none'; });
        }

        function showFieldError(id, msg) {
            var el = document.getElementById(id + 'Err');
            if (el) { el.textContent = msg; el.style.display = 'block'; }
        }

        function validate() {
            clearErrors();
            var ok = true;

            var identifier = document.getElementById('identifier').value.trim();
            if (!identifier) { showFieldError('identifier', '请输入开发者标识'); ok = false; }
            else if (!/^[a-zA-Z][a-zA-Z0-9_-]{2,}$/.test(identifier)) { showFieldError('identifier', '标识需以字母开头，至少3位，仅限字母、数字、下划线和连字符'); ok = false; }

            var name = document.getElementById('name').value.trim();
            if (!name) { showFieldError('name', '请输入显示名称'); ok = false; }

            if (currentType === 1) {
                var realName = document.getElementById('realName').value.trim();
                if (!realName) { showFieldError('realName', '请输入真实姓名'); ok = false; }
                var idCard = document.getElementById('idCard').value.trim();
                if (!idCard) { showFieldError('idCard', '请输入身份证号'); ok = false; }
            } else {
                var enterpriseName = document.getElementById('enterpriseName').value.trim();
                if (!enterpriseName) { showFieldError('enterpriseName', '请输入企业名称'); ok = false; }
                var enterpriseLicense = document.getElementById('enterpriseLicense').value.trim();
                if (!enterpriseLicense) { showFieldError('enterpriseLicense', '请输入营业执照号'); ok = false; }
            }

            return ok;
        }

        window.submitApply = function() {
            if (isSubmitting) return;
            if (!validate()) return;
            isSubmitting = true;

            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = '提交中...';

            var data = {
                type: currentType,
                identifier: document.getElementById('identifier').value.trim(),
                name: document.getElementById('name').value.trim(),
                slogan: document.getElementById('slogan').value.trim(),
                introduction: document.getElementById('introduction').value.trim(),
                website: document.getElementById('website').value.trim(),
                email: document.getElementById('email').value.trim(),
                wechat: document.getElementById('wechat').value.trim(),
                github: document.getElementById('github').value.trim(),
            };

            if (currentType === 1) {
                data.real_name = document.getElementById('realName').value.trim();
                data.id_card = document.getElementById('idCard').value.trim();
            } else {
                data.enterprise_name = document.getElementById('enterpriseName').value.trim();
                data.enterprise_license = document.getElementById('enterpriseLicense').value.trim();
            }

            fetch(apiBase + '/developer/apply', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
                .then(function(r){ return r.json(); })
                .then(function(res){
                    isSubmitting = false;
                    btn.disabled = false;
                    btn.textContent = '提交申请';
                    if (res.code === 0) {
                        showToast(res.msg, 'success');
                        setTimeout(function(){ checkStatus(); }, 500);
                    } else {
                        showToast(res.msg || '提交失败', 'error');
                    }
                })
                .catch(function(err){
                    isSubmitting = false;
                    btn.disabled = false;
                    btn.textContent = '提交申请';
                    if (err.status === 422) {
                        err.json().then(function(data){
                            if (data.errors) {
                                Object.keys(data.errors).forEach(function(key){
                                    var fieldMap = {
                                        'identifier': 'identifier', 'name': 'name',
                                        'real_name': 'realName', 'id_card': 'idCard',
                                        'enterprise_name': 'enterpriseName', 'enterprise_license': 'enterpriseLicense'
                                    };
                                    var fieldId = fieldMap[key] || key;
                                    showFieldError(fieldId, data.errors[key][0]);
                                });
                            }
                        });
                    } else {
                        showToast('网络异常，请稍后重试', 'error');
                    }
                });
        };

        function checkStatus() {
            fetch(apiBase + '/developer/status')
                .then(function(r){ return r.json(); })
                .then(function(res){
                    if (res.code === 0) {
                        renderStatus(res.data.status, res.data);
                    }
                })
                .catch(function(){});
        }

        // 页面初始化：查询入驻状态
        checkStatus();
    })();
    </script>
</body>
</html>