<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>用户协议 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="盒码平台用户服务协议，明确用户与平台之间的权利与义务">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/legal/terms')) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root {
            --primary:#2563eb;--primary-dark:#1d4ed8;--primary-deep:#1e40af;
            --primary-light:#dbeafe;--primary-lighter:#eff6ff;--primary-rgb:37,99,235;
            --accent:#f97316;--success:#16a34a;--success-light:#dcfce7;
            --danger:#dc2626;--danger-light:#fee2e2;--warning:#f59e0b;--warning-light:#fef3c7;
            --text:#0f172a;--text-secondary:#475569;--text-third:#64748b;
            --bg:#fff;--bg-light:#f8fafc;--bg-dark:#0b1220;
            --border:#e2e8f0;--border-light:#f1f5f9;
            --text-footer:rgba(255,255,255,.6);--border-footer:rgba(255,255,255,.1);
            --radius:8px;--radius-lg:12px;--radius-xl:16px;
            --shadow-sm:0 1px 2px rgba(0,0,0,.05);--shadow:0 1px 3px rgba(0,0,0,.1),0 1px 2px rgba(0,0,0,.06);
            --shadow-md:0 4px 6px rgba(0,0,0,.07),0 2px 4px rgba(0,0,0,.06);
            --shadow-lg:0 10px 15px rgba(0,0,0,.1),0 4px 6px rgba(0,0,0,.05);
            --dur:.2s;--max-width:1200px;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans","PingFang SC","Microsoft YaHei",sans-serif;color:var(--text);background:var(--bg-light);line-height:1.7;-webkit-font-smoothing:antialiased}
        a{color:var(--primary);text-decoration:none}
        a:hover{color:var(--primary-dark)}

        /* 头部 */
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

        /* 内容 */
        .legal-container{max-width:var(--max-width);margin:0 auto;padding:32px 20px 48px}
        .legal-breadcrumb{font-size:13px;color:var(--text-third);margin-bottom:24px}
        .legal-breadcrumb a{color:var(--text-third)}
        .legal-breadcrumb a:hover{color:var(--primary)}
        .legal-card{background:var(--bg);border-radius:var(--radius-lg);box-shadow:var(--shadow);padding:40px 48px}
        .legal-card h1{font-size:26px;color:var(--text);margin-bottom:8px}
        .legal-card .legal-date{font-size:13px;color:var(--text-third);margin-bottom:32px}
        .legal-card h2{font-size:18px;color:var(--text);margin:28px 0 12px;padding-top:0}
        .legal-card h3{font-size:15px;color:var(--text-secondary);margin:20px 0 8px}
        .legal-card p{margin-bottom:12px;font-size:14px;color:var(--text-secondary);text-align:justify}
        .legal-card ul,.legal-card ol{padding-left:24px;margin-bottom:12px}
        .legal-card li{font-size:14px;color:var(--text-secondary);margin-bottom:6px}

        /* 页脚 */
        .footer{background:var(--bg-dark);color:var(--text-footer);padding:40px 0 24px;margin-top:48px}
        .footer-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px}
        .footer-links{display:flex;flex-wrap:wrap;gap:16px 32px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--border-footer)}
        .footer-links a{font-size:13px;color:var(--text-footer);transition:color var(--dur)}
        .footer-links a:hover{color:#fff}
        .footer-copyright{font-size:13px}

        @media(max-width:768px){
            .header-inner{flex-wrap:wrap;height:auto;padding:10px 16px;gap:10px}
            .header-search input{width:120px}
            .legal-card{padding:24px 20px}
            .legal-card h1{font-size:22px}
            .legal-card h2{font-size:16px}
        }
    </style>
</head>
<body>

{{-- 头部导航（公共 partial：Logo / 导航 / 搜索 / 登录与账号菜单） --}}
@include('niuren.boxcode::Home.partials.header')

<div class="legal-container">
    <div class="legal-breadcrumb">
        <a href="{{ boxcode_url() }}">首页</a> / <span>用户协议</span>
    </div>
    <div class="legal-card">
        <h1>用户服务协议</h1>
        <p class="legal-date">最后更新日期：2026年10月6日</p>

        <h2>一、总则</h2>
        <p>欢迎使用盒码（以下简称"本平台"）。本协议是您（以下简称"用户"）与本平台运营方之间关于使用本平台服务所订立的协议。</p>
        <p>您在注册、登录或使用本平台服务前，请务必仔细阅读并充分理解本协议的各项条款。您点击"同意"或使用本平台服务，即表示您已阅读、理解并同意接受本协议的全部条款。</p>

        <h2>二、服务内容</h2>
        <p>本平台是一个全平台软件分发服务，提供以下核心服务：</p>
        <ol>
            <li>软件信息展示与搜索服务</li>
            <li>软件下载分发服务</li>
            <li>软件评论与评分服务</li>
            <li>开发者入驻与软件发布服务</li>
            <li>软件收藏与订阅服务</li>
        </ol>
        <p>本平台有权根据业务需要不时对服务内容进行调整、升级或变更，并提前以适当方式通知用户。</p>

        <h2>三、用户注册与账户</h2>
        <h3>3.1 注册资格</h3>
        <p>用户须为具有完全民事行为能力的自然人。如果您未满18周岁，请在法定监护人的指导和同意下使用本平台。</p>
        <h3>3.2 账户安全</h3>
        <p>用户应妥善保管账户及密码信息，对以该账户进行的所有活动和事件承担法律责任。如发现账户被盗用或存在安全漏洞，应立即通知本平台。</p>
        <h3>3.3 注册信息</h3>
        <p>用户应提供真实、准确、完整的注册信息，并在信息变更时及时更新。因信息不实导致的后果由用户自行承担。</p>

        <h2>四、用户行为规范</h2>
        <p>用户在使用本平台服务时应遵守以下规范：</p>
        <ol>
            <li>遵守中华人民共和国法律法规及互联网相关管理规定</li>
            <li>禁止发布或传播违法、违规、侵权、虚假、恶意内容</li>
            <li>禁止干扰本平台正常运营，包括但不限于使用外挂、爬虫、DDoS等手段</li>
            <li>禁止利用本平台从事任何危害网络安全或社会公共利益的活动</li>
            <li>禁止恶意注册账号、刷分、刷量等不正当行为</li>
        </ol>

        <h2>五、知识产权</h2>
        <p>本平台相关标识、界面设计、程序代码等知识产权归本平台运营方所有。平台展示的软件及其相关素材的知识产权归各软件开发者或权利人所有。未经授权，任何组织或个人不得复制、传播或以其他方式使用。</p>

        <h2>六、免责声明</h2>
        <p>本平台作为软件分发平台，仅提供软件信息展示与下载链接服务。对于第三方开发者发布的软件内容、安全性、功能适用性不作任何明示或默示的保证。用户在下载使用任何软件前应自行评估风险。</p>

        <h2>七、服务变更与终止</h2>
        <p>本平台有权根据经营策略变化调整服务内容或终止服务，并以公告形式通知用户。若用户违反本协议约定，本平台有权暂停或终止向该用户提供服务，并保留追究法律责任的权利。</p>

        <h2>八、通知与送达</h2>
        <p>本协议项下的通知可通过平台公告、站内信、电子邮件等形式发送。通过平台公告方式发出的通知，自公告发布之日起视为送达。</p>

        <h2>九、法律适用与争议解决</h2>
        <p>本协议的订立、执行和解释及争议的解决均适用中华人民共和国法律。因本协议引起的或与之相关的争议，双方应友好协商解决；协商不成的，任何一方可向本平台运营方所在地有管辖权的人民法院提起诉讼。</p>

        <h2>十、其他</h2>
        <p>如本协议中任何条款被判定为无效或不可执行，其余条款仍保持有效。本平台保留对本协议的最终解释权。</p>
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