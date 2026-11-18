<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>开源协议说明 - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="常见开源许可证说明与选型指南，帮助开发者理解MIT、GPL、Apache、BSD等主流开源协议">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url(boxcode_url('/legal/license')) }}">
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
        .license-table{width:100%;border-collapse:collapse;margin:16px 0;font-size:13px}
        .license-table th{background:var(--primary-lighter);padding:10px 12px;text-align:left;font-weight:600;border:1px solid var(--border);color:var(--text)}
        .license-table td{padding:10px 12px;border:1px solid var(--border);color:var(--text-secondary)}
        .license-tag{display:inline-block;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600}
        .tag-permissive{background:var(--success-light);color:var(--success)}
        .tag-copyleft{background:var(--warning-light);color:var(--warning)}
        .tag-weak{background:var(--primary-light);color:var(--primary)}
        .footer{background:var(--bg-dark);color:var(--text-footer);padding:40px 0 24px;margin-top:48px}
        .footer-inner{max-width:var(--max-width);margin:0 auto;padding:0 20px}
        .footer-links{display:flex;flex-wrap:wrap;gap:16px 32px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--border-footer)}
        .footer-links a{font-size:13px;color:var(--text-footer);transition:color var(--dur)}.footer-links a:hover{color:#fff}
        .footer-copyright{font-size:13px}
        @media(max-width:768px){.header-inner{flex-wrap:wrap;height:auto;padding:10px 16px;gap:10px}.header-search input{width:120px}.legal-card{padding:24px 20px}.legal-card h1{font-size:22px}.legal-card h2{font-size:16px}.license-table{display:block;overflow-x:auto}}
    </style>
</head>
<body>

{{-- 头部导航（公共 partial：Logo / 导航 / 搜索 / 登录与账号菜单） --}}
@include('niuren.boxcode::Home.partials.header')

<div class="legal-container">
    <div class="legal-breadcrumb">
        <a href="{{ boxcode_url() }}">首页</a> / <span>开源协议说明</span>
    </div>
    <div class="legal-card">
        <h1>开源协议说明</h1>
        <p class="legal-date">最后更新日期：2026年10月6日</p>

        <h2>一、什么是开源协议</h2>
        <p>开源协议（Open Source License）是软件作者将源代码公开时，对他人使用、修改、分发该软件所做的许可约定。选择合适的开源协议对于保护开发者权益和促进社区发展至关重要。</p>

        <h2>二、主流开源协议对比</h2>
        <table class="license-table">
            <thead>
                <tr>
                    <th>协议</th>
                    <th>类型</th>
                    <th>商业使用</th>
                    <th>修改后闭源</th>
                    <th>专利授权</th>
                    <th>需标注版权</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>MIT</strong></td>
                    <td><span class="license-tag tag-permissive">宽松型</span></td>
                    <td>&#10003; 允许</td>
                    <td>&#10003; 允许</td>
                    <td>&#10007; 无</td>
                    <td>&#10003; 需要</td>
                </tr>
                <tr>
                    <td><strong>Apache 2.0</strong></td>
                    <td><span class="license-tag tag-permissive">宽松型</span></td>
                    <td>&#10003; 允许</td>
                    <td>&#10003; 允许</td>
                    <td>&#10003; 有</td>
                    <td>&#10003; 需要</td>
                </tr>
                <tr>
                    <td><strong>BSD (2-Clause)</strong></td>
                    <td><span class="license-tag tag-permissive">宽松型</span></td>
                    <td>&#10003; 允许</td>
                    <td>&#10003; 允许</td>
                    <td>&#10007; 无</td>
                    <td>&#10003; 需要</td>
                </tr>
                <tr>
                    <td><strong>GPL v2/v3</strong></td>
                    <td><span class="license-tag tag-copyleft">强Copyleft</span></td>
                    <td>&#10003; 允许</td>
                    <td>&#10007; 禁止</td>
                    <td>v3有</td>
                    <td>&#10003; 需要</td>
                </tr>
                <tr>
                    <td><strong>LGPL</strong></td>
                    <td><span class="license-tag tag-weak">弱Copyleft</span></td>
                    <td>&#10003; 允许</td>
                    <td>可动态链接</td>
                    <td>&#10007; 无</td>
                    <td>&#10003; 需要</td>
                </tr>
                <tr>
                    <td><strong>MPL 2.0</strong></td>
                    <td><span class="license-tag tag-weak">弱Copyleft</span></td>
                    <td>&#10003; 允许</td>
                    <td>仅文件级</td>
                    <td>&#10003; 有</td>
                    <td>&#10003; 需要</td>
                </tr>
            </tbody>
        </table>

        <h2>三、各协议详解</h2>

        <h3>3.1 MIT 许可证</h3>
        <p>MIT是最宽松的开源协议之一。允许任何人在遵守版权声明的前提下，自由使用、复制、修改、合并、出版、分发、再授权及销售软件副本。适用于希望最大化传播和使用的项目。</p>
        <p><strong>适用场景：</strong>前端库、工具类、教学项目等注重广泛采用的项目。</p>

        <h3>3.2 Apache 2.0 许可证</h3>
        <p>与MIT类似但更加完善，明确授予专利权，并包含贡献者条款。要求在每个被修改的文件中标注修改声明。</p>
        <p><strong>适用场景：</strong>企业级项目、涉及专利的技术、大型开源项目（如Android、Kubernetes）。</p>

        <h3>3.3 GPL 通用公共许可证</h3>
        <p>GPL是最严格的Copyleft协议。要求任何分发或发布基于GPL代码的软件必须同样以GPL协议开源。这被称为"传染性"条款，确保衍生作品始终开源。</p>
        <p>GPL v3相比v2增加了专利权保护、反Tivo化条款等，但部分企业因v3的严格性而坚持使用v2。</p>
        <p><strong>适用场景：</strong>希望确保软件始终保持开源的公益项目或社区项目。</p>

        <h3>3.4 LGPL 宽通用公共许可证</h3>
        <p>LGPL是GPL的宽松变体，允许商业软件通过动态链接库的方式使用LGPL代码而无需开源自身代码。修改LGPL库本身仍需开源。</p>
        <p><strong>适用场景：</strong>需要被商业软件集成的底层库。</p>

        <h3>3.5 BSD 许可证</h3>
        <p>BSD协议族（2-Clause、3-Clause）提供极大的自由度。3-Clause版本增加了"禁止用作者名义推广衍生作品"的条款。</p>
        <p><strong>适用场景：</strong>学术研究项目、基础组件。</p>

        <h3>3.6 MPL 2.0</h3>
        <p>Mozilla公共许可证采用文件级Copyleft：修改后的MPL文件必须继续以MPL协议开放，但新增的文件可以使用其他协议。</p>
        <p><strong>适用场景：</strong>需要平衡开源与商业利益的项目。</p>

        <h2>四、如何选择开源协议</h2>
        <p>在选择开源协议时，请考虑以下因素：</p>
        <ol>
            <li><strong>是否希望衍生作品也开源？</strong>是则选择GPL，否则选择MIT/BSD/Apache</li>
            <li><strong>是否涉及专利？</strong>涉及专利则推荐Apache 2.0或GPL v3</li>
            <li><strong>是否希望被商业软件集成？</strong>是则选择MIT/Apache/LGPL</li>
            <li><strong>是否担心法律风险？</strong>Apache 2.0在法律条款上最为完善</li>
        </ol>

        <h2>五、在盒码平台标注协议</h2>
        <p>当您在盒码平台发布开源软件时，请在产品信息中准确标注所使用的开源协议。如软件包含多个协议下的组件，请分别注明。发布源码包时，建议在项目根目录包含 LICENSE 文件。</p>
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