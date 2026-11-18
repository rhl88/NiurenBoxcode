<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>隐私政策 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="盒码平台隐私政策，说明我们如何收集、使用和保护您的个人信息">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/legal/privacy')) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root{--primary:#2563eb;--primary-dark:#1d4ed8;--primary-deep:#1e40af;--primary-light:#dbeafe;--primary-lighter:#eff6ff;--primary-rgb:37,99,235;--accent:#f97316;--success:#16a34a;--success-light:#dcfce7;--danger:#dc2626;--danger-light:#fee2e2;--warning:#f59e0b;--warning-light:#fef3c7;--text:#0f172a;--text-secondary:#475569;--text-third:#64748b;--bg:#fff;--bg-light:#f8fafc;--bg-dark:#0b1220;--border:#e2e8f0;--border-light:#f1f5f9;--text-footer:rgba(255,255,255,.6);--border-footer:rgba(255,255,255,.1);--radius:8px;--radius-lg:12px;--radius-xl:16px;--shadow-sm:0 1px 2px rgba(0,0,0,.05);--shadow:0 1px 3px rgba(0,0,0,.1),0 1px 2px rgba(0,0,0,.06);--shadow-md:0 4px 6px rgba(0,0,0,.07),0 2px 4px rgba(0,0,0,.06);--shadow-lg:0 10px 15px rgba(0,0,0,.1),0 4px 6px rgba(0,0,0,.05);--dur:.2s;--max-width:1200px}
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans","PingFang SC","Microsoft YaHei",sans-serif;color:var(--text);background:var(--bg-light);line-height:1.7;-webkit-font-smoothing:antialiased}
        a{color:var(--primary);text-decoration:none}a:hover{color:var(--primary-dark)}
        .header{background:var(--bg);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100}
        .header-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px;display:flex;align-items:center;height:56px;gap:24px}
        .header-logo{font-size:20px;font-weight:700;color:var(--primary-deep);white-space:nowrap}
        .header-logo i{margin-right:6px}
        .header-nav{display:flex;gap:20px;flex:1}
        .header-nav a{font-size:14px;color:var(--text-secondary);transition:color var(--dur)}
        .header-nav a:hover{color:var(--primary)}
        .header-search{display:flex;align-items:center;gap:8px}
        .header-search input{border:1px solid var(--border);border-radius:var(--radius);padding:6px 12px;font-size:13px;width:180px;outline:none;transition:border var(--dur)}
        .header-search input:focus{border-color:var(--primary)}
        .header-search button{background:var(--primary);color:#fff;border:none;border-radius:var(--radius);padding:6px 14px;cursor:pointer;font-size:13px;transition:background var(--dur)}
        .header-search button:hover{background:var(--primary-dark)}
        .legal-container{max-width:var(--max-width);margin:0 auto;padding:32px 20px 48px}
        .legal-breadcrumb{font-size:13px;color:var(--text-third);margin-bottom:24px}
        .legal-breadcrumb a{color:var(--text-third)}.legal-breadcrumb a:hover{color:var(--primary)}
        .legal-card{background:var(--bg);border-radius:var(--radius-lg);box-shadow:var(--shadow);padding:40px 48px}
        .legal-card h1{font-size:26px;color:var(--text);margin-bottom:8px}
        .legal-card .legal-date{font-size:13px;color:var(--text-third);margin-bottom:32px}
        .legal-card h2{font-size:18px;color:var(--text);margin:28px 0 12px}
        .legal-card h3{font-size:15px;color:var(--text-secondary);margin:20px 0 8px}
        .legal-card p{margin-bottom:12px;font-size:14px;color:var(--text-secondary);text-align:justify}
        .legal-card ul,.legal-card ol{padding-left:24px;margin-bottom:12px}
        .legal-card li{font-size:14px;color:var(--text-secondary);margin-bottom:6px}
        .footer{background:var(--bg-dark);color:var(--text-footer);padding:40px 0 24px;margin-top:48px}
        .footer-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px}
        .footer-links{display:flex;flex-wrap:wrap;gap:16px 32px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--border-footer)}
        .footer-links a{font-size:13px;color:var(--text-footer);transition:color var(--dur)}.footer-links a:hover{color:#fff}
        .footer-copyright{font-size:13px}
        @media(max-width:768px){.header-inner{flex-wrap:wrap;height:auto;padding:10px 16px;gap:10px}.header-search input{width:120px}.legal-card{padding:24px 20px}.legal-card h1{font-size:22px}.legal-card h2{font-size:16px}}
    </style>
</head>
<body>

{{-- 头部导航（公共 partial：Logo / 导航 / 搜索 / 登录与账号菜单） --}}
@include('niuren.boxcode::Home.partials.header')

<div class="legal-container">
    <div class="legal-breadcrumb">
        <a href="{{ boxcode_url() }}">首页</a> / <span>隐私政策</span>
    </div>
    <div class="legal-card">
        <h1>隐私政策</h1>
        <p class="legal-date">最后更新日期：2026年10月6日</p>

        <h2>一、引言</h2>
        <p>本平台（以下简称"我们"）深知个人信息对您的重要性，并致力于保护您的个人信息安全。本隐私政策旨在向您说明我们如何收集、使用、存储和共享您的个人信息，以及您享有的相关权利。</p>

        <h2>二、我们收集的信息</h2>
        <h3>2.1 您主动提供的信息</h3>
        <ul>
            <li><strong>注册信息：</strong>当您注册账号时，我们收集您的用户名、邮箱地址和密码（加密存储）。</li>
            <li><strong>开发者入驻信息：</strong>当您申请成为开发者时，我们收集您的名称、联系方式、GitHub账号等信息。</li>
            <li><strong>评论内容：</strong>当您发表评论或评分时，我们收集您发布的内容。</li>
        </ul>
        <h3>2.2 自动收集的信息</h3>
        <ul>
            <li><strong>日志信息：</strong>包括IP地址、浏览器类型与版本、访问时间、访问页面等。</li>
            <li><strong>设备信息：</strong>设备型号、操作系统版本、屏幕分辨率等。</li>
            <li><strong>Cookie：</strong>用于维持登录状态、记住偏好设置等。详见Cookie说明。</li>
        </ul>

        <h2>三、信息的使用</h2>
        <p>我们收集的信息用于以下目的：</p>
        <ol>
            <li>提供、维护和改进平台服务</li>
            <li>处理用户的注册、登录和身份验证</li>
            <li>向用户发送服务相关的通知</li>
            <li>发现和防范欺诈、滥用及安全威胁</li>
            <li>遵守法律法规的要求</li>
        </ol>

        <h2>四、信息的存储与保护</h2>
        <h3>4.1 存储期限</h3>
        <p>我们仅在实现目的所必需的最短期限内保留您的个人信息，除非法律法规另有要求。</p>
        <h3>4.2 安全措施</h3>
        <p>我们采用业界通行的安全技术和组织管理措施保护您的信息，包括但不限于数据加密传输、访问控制、安全审计等。但请注意，互联网上没有任何安全措施是完美无缺的。</p>
        <h3>4.3 数据跨境</h3>
        <p>我们的服务部署在中国境内，所有个人信息均存储在中国境内的服务器上。</p>

        <h2>五、信息的共享与披露</h2>
        <p>我们不会向第三方出售您的个人信息。在以下情形我们可能共享或披露您的信息：</p>
        <ol>
            <li>获得您的明确同意或授权</li>
            <li>根据法律法规或行政、司法机关的要求</li>
            <li>为保护我们或公众的合法权益所必需</li>
            <li>与可信赖的合作伙伴共享，用于数据处理和服务托管（我们要求其遵守保密义务）</li>
        </ol>

        <h2>六、您的权利</h2>
        <p>根据适用法律，您享有以下权利：</p>
        <ul>
            <li><strong>访问权：</strong>您可以查看我们持有的您的个人信息</li>
            <li><strong>更正权：</strong>您可以在个人中心修改不准确的信息</li>
            <li><strong>删除权：</strong>您可以请求删除您的账户和相关数据</li>
            <li><strong>撤回同意：</strong>您可以随时撤回之前给予的同意</li>
        </ul>

        <h2>七、未成年人保护</h2>
        <p>我们特别重视未成年人个人信息的保护。如果您是未满14周岁的儿童，在使用我们的服务前应先取得监护人的同意。</p>

        <h2>八、Cookie使用说明</h2>
        <p>我们使用Cookie和类似技术来提升您的使用体验：</p>
        <ul>
            <li><strong>必要Cookie：</strong>用于维持登录状态，是服务正常运行所必需的</li>
            <li><strong>功能Cookie：</strong>记录您的偏好设置，如语言、主题等</li>
            <li><strong>分析Cookie：</strong>帮助我们了解服务使用情况以改进服务</li>
            <li>您可以通过浏览器设置管理或禁用Cookie，但这可能影响部分功能的使用</li>
        </ul>

        <h2>九、隐私政策更新</h2>
        <p>我们可能会不时更新本隐私政策。更新后的版本将在本页面发布并标注生效日期。如涉及重大变更，我们将通过适当方式通知您。</p>

        <h2>十、联系我们</h2>
        <p>如您对本隐私政策有任何疑问或建议，或希望行使您的权利，请通过平台公布的电子邮箱与我们联系，我们将在15个工作日内回复。</p>
    </div>
</div>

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

</body>
</html>