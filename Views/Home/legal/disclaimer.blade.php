<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>免责声明 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="盒码平台免责声明，明确平台作为软件分发服务的责任边界与使用提示">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/legal/disclaimer')) }}">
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
        .legal-card .warning-box{background:var(--warning-light);border-left:4px solid var(--warning);padding:16px 20px;border-radius:0 var(--radius) var(--radius) 0;margin:16px 0}
        .legal-card .warning-box p{font-size:13px;margin-bottom:4px;color:var(--text)}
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
        <a href="{{ boxcode_url() }}">首页</a> / <span>免责声明</span>
    </div>
    <div class="legal-card">
        <h1>免责声明</h1>
        <p class="legal-date">最后更新日期：2026年10月6日</p>

        <div class="warning-box">
            <p><strong>&#9888; 重要提示：</strong>在下载和使用任何软件之前，请仔细阅读本免责声明。使用本平台即表示您已理解并同意本声明的全部内容。</p>
        </div>

        <h2>一、平台定位说明</h2>
        <p>盒码（以下简称"本平台"）是一个软件分发平台，为用户提供软件信息展示、搜索和下载链接服务。本平台不直接开发、制作或修改任何第三方软件，平台上的软件内容均由入驻的开发者或版权方提供。</p>

        <h2>二、软件内容免责</h2>
        <h3>2.1 不承担责任的情形</h3>
        <p>对于平台上发布的任何第三方软件，本平台不作以下保证：</p>
        <ol>
            <li>软件功能的准确性、完整性、可靠性或适用性</li>
            <li>软件不包含病毒、恶意代码或其他有害组件</li>
            <li>软件不会对用户设备、数据造成损害或丢失</li>
            <li>软件符合用户的具体需求或预期</li>
            <li>软件描述的准确性和真实性</li>
        </ol>

        <h3>2.2 用户自行承担的风险</h3>
        <p>用户在下载、安装和使用任何软件所产生的风险完全由用户自行承担。本平台建议用户：</p>
        <ul>
            <li>在下载前阅读软件的详细介绍和用户评价</li>
            <li>使用正版、可信的杀毒软件进行安全扫描</li>
            <li>重要数据使用前做好备份</li>
            <li>优先选择知名开发者发布的高评分软件</li>
        </ul>

        <h2>三、外部链接免责</h2>
        <p>本平台可能包含指向第三方网站或资源的链接。这些链接仅为方便用户提供，不代表本平台对其内容的认可。本平台无权控制第三方网站，对其内容、隐私政策、安全措施等不承担任何责任。</p>

        <h2>四、服务可用性</h2>
        <p>本平台致力于提供稳定可靠的服务，但不保证服务不中断、及时响应或完全无错误。因系统维护、网络故障、自然灾害、黑客攻击等不可抗力因素导致的服务中断或数据丢失，本平台不承担责任。</p>

        <h2>五、用户内容</h2>
        <p>用户在平台发布的评论、评分等内容仅代表用户个人观点，不代表本平台的立场。用户对自身发布内容的合法性、真实性承担全部责任。本平台有权删除违规内容但无义务对所有内容进行事前审查。</p>

        <h2>六、知识产权</h2>
        <p>本平台尊重知识产权，要求所有入驻开发者确保其发布的软件拥有合法的知识产权或授权。如认为平台上任何内容侵犯了您的合法权益，请通过DMCA流程联系我们，我们将及时处理。</p>

        <h2>七、赔偿限制</h2>
        <p>在法律允许的最大范围内，本平台及其关联方不对因使用或无法使用平台服务而产生的任何直接、间接、附带、特殊或后果性损害承担赔偿责任，包括但不限于利润损失、数据丢失、商誉损害等。</p>

        <h2>八、声明更新</h2>
        <p>本平台保留随时更新本免责声明的权利。更新后的声明一经发布即生效。建议用户定期查阅本页面以了解最新条款。</p>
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