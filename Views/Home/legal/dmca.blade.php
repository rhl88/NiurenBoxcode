<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DMCA版权指引 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="盒码平台DMCA版权保护指引，说明版权侵权的投诉与反通知流程">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/legal/dmca')) }}">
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
        .legal-card .info-box{background:var(--primary-lighter);border-left:4px solid var(--primary);padding:16px 20px;border-radius:0 var(--radius) var(--radius) 0;margin:16px 0}
        .legal-card .info-box p{font-size:13px;margin-bottom:4px;color:var(--text)}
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
        <a href="{{ boxcode_url() }}">首页</a> / <span>DMCA指引</span>
    </div>
    <div class="legal-card">
        <h1>DMCA版权保护指引</h1>
        <p class="legal-date">最后更新日期：2026年10月6日</p>

        <h2>一、版权保护承诺</h2>
        <p>盒码（以下简称"本平台"）尊重知识产权，严格遵循《中华人民共和国著作权法》、《信息网络传播权保护条例》及相关国际版权保护公约。本平台积极响应合法的版权侵权投诉，并采取适当措施。</p>

        <h2>二、版权侵权投诉流程</h2>
        <p>如您认为本平台上发布的软件侵犯了您的著作权，请按以下要求提交侵权投诉通知：</p>

        <h3>2.1 投诉必备要素</h3>
        <p>有效的侵权投诉通知应包含以下信息：</p>
        <ol>
            <li><strong>权利人信息：</strong>权利人的姓名/名称、联系方式（含地址、电话、电子邮箱）</li>
            <li><strong>权利证明：</strong>被侵权作品的著作权登记证书或其他权属证明材料的复印件</li>
            <li><strong>侵权内容定位：</strong>本平台上涉嫌侵权内容的精确网址（URL）及内容描述</li>
            <li><strong>初步证据：</strong>说明被投诉内容如何构成侵权的初步证明材料</li>
            <li><strong>真实性声明：</strong>声明投诉通知中的信息真实准确，投诉人是权利人或经权利人合法授权</li>
            <li><strong>电子或手写签名：</strong>权利人或授权代理人的签名</li>
        </ol>

        <div class="info-box">
            <p><strong>&#9432; 提示：</strong>请注意，故意提交虚假或误导性的侵权投诉可能承担法律责任。建议在提交投诉前咨询法律专业人士。</p>
        </div>

        <h2>三、投诉处理流程</h2>
        <ol>
            <li><strong>收件确认：</strong>我们收到完整、有效的投诉通知后，将在3个工作日内确认收件</li>
            <li><strong>初步审查：</strong>对投诉材料进行形式审查，判断是否符合法律要求</li>
            <li><strong>内容处理：</strong>初审通过后，我们将在5个工作日内对涉嫌侵权内容采取移除、屏蔽等措施</li>
            <li><strong>通知被投诉方：</strong>将投诉通知转送给被投诉的软件发布者</li>
            <li><strong>结案通知：</strong>处理完成后通知投诉方和被投诉方</li>
        </ol>

        <h2>四、反通知程序</h2>
        <p>如您是被投诉的软件发布者，认为被移除的内容不构成侵权，可以提交反通知。反通知应包含：</p>
        <ol>
            <li>您的姓名/名称、联系方式</li>
            <li>被移除内容的URL和移除前的描述</li>
            <li>不构成侵权的初步证明材料（如自身著作权证明、合法授权文件等）</li>
            <li>真实性和承担法律责任的声明</li>
            <li>签名（电子或手写）</li>
        </ol>
        <p>收到合格的反通知后，我们将恢复被移除内容，除非投诉方在10个工作日内提供已提起诉讼的证明。</p>

        <h2>五、重复侵权政策</h2>
        <p>对于多次被确认侵权的软件发布者，本平台将采取更严厉的措施，包括但不限于：</p>
        <ul>
            <li>限制或暂停软件发布权限</li>
            <li>冻结或注销开发者账号</li>
            <li>保留追究法律责任的权利</li>
        </ul>

        <h2>六、权利救济建议</h2>
        <p>版权侵权属于法律纠纷，本指引中的处理流程不能替代法律程序。如果您需要更全面的保护，建议：</p>
        <ul>
            <li>向有管辖权的人民法院提起诉讼</li>
            <li>向版权行政管理部门投诉举报</li>
            <li>咨询知识产权专业律师</li>
        </ul>

        <h2>七、联系方式</h2>
        <p>版权侵权投诉请通过平台公布的电子邮箱发送，邮件标题请注明"版权侵权投诉"。我们收到后将按本指引流程处理。</p>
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