<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ isset($software) ? '编辑软件 - ' . $software->name : '新增软件' }} - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="开发者软件管理">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <style>
        :root {
            --primary: #2563eb; --primary-dark: #1d4ed8; --primary-light: #dbeafe;
            --primary-lighter: #eff6ff; --primary-rgb: 37,99,235;
            --accent: #f97316; --success: #16a34a; --success-light: #dcfce7;
            --danger: #dc2626; --danger-light: #fee2e2;
            --warning: #f59e0b; --warning-light: #fef3c7;
            --text: #0f172a; --text-secondary: #475569; --text-third: #64748b; --text-light: #94a3b8;
            --bg: #ffffff; --bg-gray: #f8fafc; --bg-muted: #f1f5f9; --bg-dark: #0b1220;
            --border: #e2e8f0; --border-strong: #cbd5e1;
            --shadow: 0 1px 2px rgba(15,23,42,.04),0 1px 3px rgba(15,23,42,.06);
            --shadow-md: 0 2px 6px rgba(15,23,42,.06),0 6px 16px rgba(15,23,42,.08);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --ease-out: cubic-bezier(.16,1,.3,1); --dur: .28s;
            --max-width: 1200px; --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95); --overlay: rgba(0,0,0,.6); --danger-rgb: 220,38,38;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:"PingFang SC","Microsoft YaHei","Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;color:var(--text);background:var(--bg-gray);line-height:1.6;-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none}img{max-width:100%;display:block}ul{list-style:none}button{cursor:pointer;font-family:inherit}
        .container{max-width:var(--max-width);margin:0 auto;padding:0 20px}

        .header{position:fixed;top:0;left:0;right:0;z-index:1000;height:var(--header-height);background:var(--bg-alpha);backdrop-filter:blur(8px);border-bottom:1px solid var(--border);display:flex;align-items:center}
        .header-inner{display:flex;align-items:center;justify-content:space-between;max-width:1200px;width:100%;margin:0 auto;padding:0 20px}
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

        .breadcrumb-bar{background:var(--bg);border-bottom:1px solid var(--border);padding:12px 0}
        .breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--text-third)}
        .breadcrumb a:hover{color:var(--primary)}
        .sep{font-size:10px}

        .page-head{padding:28px 0 20px;background:var(--bg);border-bottom:1px solid var(--border)}
        .page-head h1{font-size:20px;font-weight:700}

        .section{padding:28px 0}

        .form-card{background:var(--bg);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;margin-bottom:20px}
        .form-card-header{padding:16px 24px;border-bottom:1px solid var(--border);font-size:15px;font-weight:600;display:flex;align-items:center;gap:8px;background:var(--bg-gray)}
        .form-card-body{padding:24px}

        .form-group{margin-bottom:20px}
        .form-group:last-child{margin-bottom:0}
        .form-label{display:block;font-size:13px;font-weight:600;color:var(--text-secondary);margin-bottom:6px}
        .form-label .required{color:var(--danger);margin-left:2px}
        .form-label .hint{font-weight:400;color:var(--text-light);font-size:12px}
        .form-input,.form-select,.form-textarea{width:100%;padding:9px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;font-family:inherit;color:var(--text);outline:none;transition:border-color .2s;background:var(--bg)}
        .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.1)}
        .form-select{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;padding-right:32px}
        .form-textarea{resize:vertical;min-height:100px}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .form-hint{font-size:12px;color:var(--text-light);margin-top:4px}
        .form-error{font-size:12px;color:var(--danger);margin-top:4px;display:none}
        .form-input.error,.form-select.error,.form-textarea.error{border-color:var(--danger);box-shadow:0 0 0 3px rgba(var(--danger-rgb),.1)}

        /* 上传进度条 */
        .upload-progress{margin-top:12px;height:6px;background:var(--bg-muted);border-radius:3px;overflow:hidden;display:none}
        .upload-progress-bar{height:100%;background:var(--primary);border-radius:3px;transition:width .3s;width:0}
        .upload-progress-text{font-size:12px;color:var(--text-third);margin-top:4px;text-align:center;display:none}

        .upload-zone{border:2px dashed var(--border);border-radius:var(--radius);padding:28px;text-align:center;cursor:pointer;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s}
        .upload-zone:hover{border-color:var(--primary);background:var(--primary-lighter)}
        .upload-zone.has-file{border-style:solid;border-color:var(--border-strong)}
        .upload-zone input{display:none}
        .upload-icon{font-size:36px;color:var(--text-light);margin-bottom:8px}
        .upload-text{font-size:13px;color:var(--text-third)}
        .upload-preview{display:flex;align-items:center;gap:12px;margin-top:12px}
        .upload-preview img{width:48px;height:48px;border-radius:8px;object-fit:cover;border:1px solid var(--border)}
        .upload-preview-name{font-size:13px;color:var(--text-secondary);flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .upload-preview-remove{color:var(--danger);font-size:18px;cursor:pointer;flex-shrink:0}

        .screenshot-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px;margin-bottom:12px}
        .screenshot-item{position:relative;aspect-ratio:16/10;border-radius:8px;overflow:hidden;border:1px solid var(--border)}
        .screenshot-item img{width:100%;height:100%;object-fit:cover}
        .screenshot-item .remove-btn{position:absolute;top:4px;right:4px;width:24px;height:24px;border-radius:50%;background:var(--overlay);color:var(--bg);display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;opacity:0;transition:opacity .2s;border:none;padding:0}
        .screenshot-item:hover .remove-btn{opacity:1}

        .toggle-switch{position:relative;display:inline-block;width:44px;height:24px}
        .toggle-switch input{display:none}
        .toggle-slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:var(--border);border-radius:24px;transition:.3s}
        .toggle-slider:before{content:"";position:absolute;height:18px;width:18px;left:3px;bottom:3px;background:var(--bg);border-radius:50%;transition:.3s}
        .toggle-switch input:checked + .toggle-slider{background:var(--primary)}
        .toggle-switch input:checked + .toggle-slider:before{transform:translateX(20px)}

        .toggle-row{display:flex;align-items:center;gap:12px}
        .toggle-label{font-size:14px;font-weight:500}

        .source-section{display:none}
        .source-section.visible{display:block}

        .form-actions{display:flex;justify-content:flex-end;gap:12px;padding:20px 0 40px}
        .btn{padding:10px 28px;border-radius:var(--radius);font-size:14px;font-weight:500;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;border:none}
        .btn-primary{background:var(--primary);color:var(--bg)}
        .btn-primary:hover{background:var(--primary-dark)}
        .btn-primary:disabled{opacity:.5;cursor:not-allowed}
        .btn-outline{background:var(--bg);color:var(--text-secondary);border:1px solid var(--border)}
        .btn-outline:hover{background:var(--bg-muted)}

        .toast{position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:12px 24px;border-radius:var(--radius);font-size:14px;animation:toastIn var(--dur) var(--ease-out),toastOut .3s 2.2s var(--ease-out)}
        .toast-success{background:var(--success);color:var(--bg)}
        .toast-error{background:var(--danger);color:var(--bg)}
        @keyframes toastIn{from{opacity:0;transform:translateX(-50%) translateY(-12px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
        @keyframes toastOut{from{opacity:1}to{opacity:0}}

        .footer{margin-top:20px;border-top:1px solid var(--border);background:var(--bg);padding:24px 0}
        .footer-inner{max-width:1200px;margin:0 auto;padding:0 20px;text-align:center}
        .footer-links{display:flex;justify-content:center;gap:24px;margin-bottom:12px;flex-wrap:wrap}
        .footer-links a{font-size:13px;color:var(--text-third);transition:color .2s}
        .footer-links a:hover{color:var(--primary)}
        .footer-copyright{font-size:12px;color:var(--text-light)}

        @media (max-width:768px){.header{backdrop-filter:none;background:var(--bg)}
            .header-nav{display:none}
            .form-row{grid-template-columns:1fr}
            .screenshot-list{grid-template-columns:repeat(2,1fr)}
        }

        /* 无障碍 - 跳过导航 */
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .sr-only-focusable:focus{position:fixed;top:0;left:0;z-index:10000;width:auto;height:auto;padding:12px 24px;margin:0;overflow:visible;clip:auto;white-space:normal;background:var(--primary);color:var(--bg);font-size:14px;font-weight:600;text-decoration:none;border-radius:0 0 var(--radius) 0}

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
                    <a href="{{ boxcode_url('/user/developer/software') }}">软件管理</a>
                    <span class="sep"><i class="fa fa-angle-right"></i></span>
                    <span>{{ isset($software) ? '编辑软件' : '新增软件' }}</span>
                </div>
            </div>
        </div>

        <div class="page-head">
            <div class="container">
                <h1>{{ isset($software) ? '编辑软件' : '新增软件' }}</h1>
            </div>
        </div>

        <div class="section">
            <div class="container">
                <form id="softwareForm" onsubmit="return false;">
                    <input type="hidden" id="softwareId" value="{{ isset($software) ? $software->id : '' }}">

                    {{-- 基础信息 --}}
                    <div class="form-card">
                        <div class="form-card-header"><i class="fa fa-info-circle"></i> 基础信息</div>
                        <div class="form-card-body">
                            <div class="form-group">
                                <label class="form-label">软件名称 <span class="required">*</span></label>
                                <input type="text" class="form-input" id="inpName" maxlength="150" placeholder="请输入软件名称" value="{{ isset($software) ? $software->name : '' }}">
                                <div class="form-error" id="errName"></div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">标识 <span class="required">*</span> <span class="hint">(URL 友好，如 my-app)</span></label>
                                    <input type="text" class="form-input" id="inpSlug" maxlength="200" placeholder="如 my-software" value="{{ isset($software) ? $software->slug : '' }}">
                                    <div class="form-error" id="errSlug"></div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">所属分类 <span class="required">*</span></label>
                                    <select class="form-select" id="inpCategory">
                                        <option value="">请选择分类</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ isset($software) && $software->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-error" id="errCategory"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">运行平台 <span class="required">*</span></label>
                                <select class="form-select" id="inpPlatform">
                                    <option value="">请选择平台</option>
                                    <option value="pc" {{ isset($software) && $software->platform === 'pc' ? 'selected' : '' }}>PC端</option>
                                    <option value="mobile" {{ isset($software) && $software->platform === 'mobile' ? 'selected' : '' }}>移动端</option>
                                    <option value="web" {{ isset($software) && $software->platform === 'web' ? 'selected' : '' }}>Web类</option>
                                    <option value="other" {{ isset($software) && $software->platform === 'other' ? 'selected' : '' }}>其他平台</option>
                                </select>
                                <div class="form-error" id="errPlatform"></div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">软件图标</label>
                                <div class="upload-zone {{ isset($software) && $software->icon ? 'has-file' : '' }}" id="iconUpload">
                                    <input type="file" accept="image/*" onchange="uploadIcon(this)">
                                    <i class="fa fa-cloud-upload upload-icon"></i>
                                    <div class="upload-text">点击上传图标（支持 jpg/png，≤2MB）</div>
                                    <div id="iconPreview" style="display:{{ isset($software) && $software->icon ? 'flex' : 'none' }}" class="upload-preview">
                                        <img id="iconPreviewImg" src="{{ isset($software) ? $software->icon : '' }}" alt="图标预览">
                                        <span class="upload-preview-name" id="iconPreviewName"></span>
                                        <i class="fa fa-times upload-preview-remove" onclick="removeIcon(event)"></i>
                                    </div>
                                </div>
                                <input type="hidden" id="inpIcon" value="{{ isset($software) ? $software->icon : '' }}">
                                <div class="upload-progress" id="iconProgress"><div class="upload-progress-bar" id="iconProgressBar"></div></div>
                                <div class="upload-progress-text" id="iconProgressText"></div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">摘要</label>
                                <input type="text" class="form-input" id="inpSummary" maxlength="300" placeholder="一句话介绍软件" value="{{ isset($software) ? $software->summary : '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">详细描述</label>
                                <textarea class="form-textarea" id="inpDescription" placeholder="详细介绍软件功能、特色、使用场景等">{{ isset($software) ? $software->description : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- 源码信息 --}}
                    <div class="form-card">
                        <div class="form-card-header"><i class="fa fa-code"></i> 源码信息</div>
                        <div class="form-card-body">
                            <div class="form-group">
                                <div class="toggle-row">
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="inpHasSource" {{ isset($software) && $software->has_source_code ? 'checked' : '' }} onchange="toggleSourceSection()">
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <span class="toggle-label">包含源代码</span>
                                </div>
                                <div class="form-hint">开启后需填写源码相关信息</div>
                            </div>
                            <div class="source-section {{ isset($software) && $software->has_source_code ? 'visible' : '' }}" id="sourceSection">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">开源协议</label>
                                        <select class="form-select" id="inpLicense">
                                            <option value="">无</option>
                                            <option value="MIT" {{ isset($software) && $software->open_source_license === 'MIT' ? 'selected' : '' }}>MIT</option>
                                            <option value="Apache-2.0" {{ isset($software) && $software->open_source_license === 'Apache-2.0' ? 'selected' : '' }}>Apache-2.0</option>
                                            <option value="GPL-3.0" {{ isset($software) && $software->open_source_license === 'GPL-3.0' ? 'selected' : '' }}>GPL-3.0</option>
                                            <option value="BSD-3" {{ isset($software) && $software->open_source_license === 'BSD-3' ? 'selected' : '' }}>BSD-3</option>
                                            <option value="木兰" {{ isset($software) && $software->open_source_license === '木兰' ? 'selected' : '' }}>木兰宽松许可证</option>
                                            <option value="other" {{ isset($software) && $software->open_source_license && !in_array($software->open_source_license, ['MIT','Apache-2.0','GPL-3.0','BSD-3','木兰']) ? 'selected' : '' }}>其他</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">开发语言</label>
                                        <input type="text" class="form-input" id="inpDevLang" maxlength="50" placeholder="如 PHP/Java/Python" value="{{ isset($software) ? $software->dev_language : '' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">开发环境</label>
                                    <input type="text" class="form-input" id="inpDevEnv" maxlength="300" placeholder="如 PHP 8.0 + MySQL 5.7 + Redis" value="{{ isset($software) ? $software->dev_environment : '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">编译/部署指南</label>
                                    <textarea class="form-textarea" id="inpCompileGuide" placeholder="请描述项目的编译或部署步骤">{{ isset($software) ? $software->compile_guide : '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">源码使用指南</label>
                                    <textarea class="form-textarea" id="inpSourceGuide" placeholder="源码的使用说明、API 文档链接、二次开发注意事项等">{{ isset($software) ? $software->source_usage_guide : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 扩展信息 --}}
                    <div class="form-card">
                        <div class="form-card-header"><i class="fa fa-link"></i> 扩展信息</div>
                        <div class="form-card-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">官网地址</label>
                                    <input type="text" class="form-input" id="inpWebsite" maxlength="300" placeholder="https://" value="{{ isset($software) ? $software->website : '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">演示地址</label>
                                    <input type="text" class="form-input" id="inpDemoUrl" maxlength="300" placeholder="https://" value="{{ isset($software) ? $software->demo_url : '' }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">视频地址</label>
                                    <input type="text" class="form-input" id="inpVideoUrl" maxlength="300" placeholder="https://" value="{{ isset($software) ? $software->video_url : '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">支持语言</label>
                                    <input type="text" class="form-input" id="inpLanguages" maxlength="100" placeholder="如 简体中文/English" value="{{ isset($software) ? $software->supported_languages : '' }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">免责声明</label>
                                <textarea class="form-textarea" id="inpDisclaimer" placeholder="免责声明内容，将在软件详情页展示">{{ isset($software) ? $software->disclaimer : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- 软件截图 --}}
                    <div class="form-card">
                        <div class="form-card-header"><i class="fa fa-image"></i> 软件截图</div>
                        <div class="form-card-body">
                            <div class="screenshot-list" id="screenshotList">
                                @if(isset($software) && $software->screenshots->isNotEmpty())
                                    @foreach($software->screenshots->sortBy('sort') as $shot)
                                    <div class="screenshot-item">
                                        <img src="{{ $shot->image_url }}" alt="{{ $shot->alt ?? '' }}">
                                        <button type="button" class="remove-btn" onclick="removeScreenshot(this)"><i class="fa fa-times"></i></button>
                                        <input type="hidden" name="screenshots[]" value="{{ $shot->image_url }}">
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="upload-zone" id="shotUpload">
                                <input type="file" accept="image/*" multiple onchange="uploadScreenshots(this)">
                                <i class="fa fa-cloud-upload upload-icon"></i>
                                <div class="upload-text">点击上传截图（支持 jpg/png，≤5MB，可多选）</div>
                            </div>
                            <div class="upload-progress" id="shotProgress"><div class="upload-progress-bar" id="shotProgressBar"></div></div>
                            <div class="upload-progress-text" id="shotProgressText"></div>
                        </div>
                    </div>

                    {{-- 标签 --}}
                    <div class="form-card">
                        <div class="form-card-header"><i class="fa fa-tags"></i> 标签</div>
                        <div class="form-card-body">
                            <div class="form-group">
                                <input type="text" class="form-input" id="inpTags" placeholder="多个标签用逗号分隔，如：后台管理,CRM,数据分析" value="{{ isset($software) && $software->tags->isNotEmpty() ? $software->tags->pluck('tag_name')->implode(',') : '' }}">
                                <div class="form-hint">标签有助于用户搜索到你的软件</div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">上下架状态</label>
                                <select class="form-select" id="inpStatus" style="max-width:200px">
                                    <option value="1" {{ !isset($software) || $software->status == 1 ? 'selected' : '' }}>上架</option>
                                    <option value="0" {{ isset($software) && $software->status == 0 ? 'selected' : '' }}>下架</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ boxcode_url('/user/developer/software') }}" class="btn btn-outline">取消</a>
                        <button class="btn btn-primary" id="submitBtn" onclick="submitForm()">保存</button>
                    </div>
                </form>
            </div>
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
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var formDirty = false;
        var isSubmitting = false;

        function markDirty() { formDirty = true; }

        function showToast(msg, type) {
            type = type || 'success';
            var t = document.createElement('div');
            t.className = 'toast toast-' + type;
            t.textContent = msg;
            document.body.appendChild(t);
            setTimeout(function(){ t.remove(); }, 2500);
        }

        // 离开页面提示
        window.addEventListener('beforeunload', function(e) {
            if (formDirty && !isSubmitting) {
                e.preventDefault();
                e.returnValue = '您有未保存的更改，确定要离开吗？';
                return e.returnValue;
            }
        });

        // 监听表单字段变更
        document.querySelectorAll('#softwareForm input, #softwareForm textarea, #softwareForm select').forEach(function(el) {
            el.addEventListener('change', markDirty);
            el.addEventListener('input', markDirty);
        });

        // 带进度的上传
        function uploadWithProgress(url, file, onProgress, onComplete, onError) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', url);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable && onProgress) {
                    onProgress(Math.round(e.loaded / e.total * 100));
                }
            });
            xhr.addEventListener('load', function() {
                try {
                    var res = JSON.parse(xhr.responseText);
                    onComplete(res);
                } catch(e) {
                    onError('响应解析失败');
                }
            });
            xhr.addEventListener('error', function() {
                onError('网络错误');
            });
            var fd = new FormData();
            fd.append('file', file);
            xhr.send(fd);
        }

        function showUploadProgress(barId, textId, show) {
            document.getElementById(barId).parentElement.style.display = show ? 'block' : 'none';
            document.getElementById(textId).style.display = show ? 'block' : 'none';
        }

        function updateUploadProgress(barId, textId, pct) {
            document.getElementById(barId).style.width = pct + '%';
            document.getElementById(textId).textContent = pct + '%';
        }

        window.toggleSourceSection = function() {
            var checked = document.getElementById('inpHasSource').checked;
            var el = document.getElementById('sourceSection');
            if (checked) { el.classList.add('visible'); }
            else { el.classList.remove('visible'); }
            markDirty();
        };

        window.uploadIcon = function(input) {
            var file = input.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) { showToast('图标不能超过2MB', 'error'); return; }
            var preview = document.getElementById('iconPreview');
            var previewImg = document.getElementById('iconPreviewImg');
            var previewName = document.getElementById('iconPreviewName');
            var inpIcon = document.getElementById('inpIcon');
            document.getElementById('iconUpload').classList.add('has-file');
            showUploadProgress('iconProgress', 'iconProgressText', true);
            uploadWithProgress(
                apiBase + '/developer/upload-icon',
                file,
                function(pct) { updateUploadProgress('iconProgress', 'iconProgressText', pct); },
                function(res) {
                    showUploadProgress('iconProgress', 'iconProgressText', false);
                    if (res.code !== 0) { showToast(res.msg || '上传失败', 'error'); return; }
                    inpIcon.value = res.data.url;
                    previewImg.src = res.data.url;
                    previewName.textContent = file.name;
                    preview.style.display = 'flex';
                    markDirty();
                },
                function(msg) {
                    showUploadProgress('iconProgress', 'iconProgressText', false);
                    showToast(msg, 'error');
                }
            );
        };

        window.removeIcon = function(e) {
            e.stopPropagation();
            document.getElementById('inpIcon').value = '';
            document.getElementById('iconPreview').style.display = 'none';
            document.getElementById('iconUpload').classList.remove('has-file');
            markDirty();
        };

        window.uploadScreenshots = function(input) {
            var files = input.files;
            if (!files.length) return;
            var list = document.getElementById('screenshotList');
            var pending = files.length;
            var completed = 0;
            showUploadProgress('shotProgress', 'shotProgressText', true);
            Array.prototype.forEach.call(files, function(file) {
                if (file.size > 5 * 1024 * 1024) {
                    showToast('截图不能超过5MB', 'error');
                    completed++;
                    if (completed >= pending) showUploadProgress('shotProgress', 'shotProgressText', false);
                    return;
                }
                uploadWithProgress(
                    apiBase + '/developer/upload-screenshot',
                    file,
                    function(pct) { updateUploadProgress('shotProgress', 'shotProgressText', pct); },
                    function(res) {
                        completed++;
                        if (completed >= pending) showUploadProgress('shotProgress', 'shotProgressText', false);
                        if (res.code !== 0) { showToast(res.msg || '上传失败', 'error'); return; }
                        var div = document.createElement('div');
                        div.className = 'screenshot-item';
                        div.innerHTML = '<img src="' + res.data.url + '" alt="截图"><button type="button" class="remove-btn" onclick="removeScreenshot(this)"><i class="fa fa-times"></i></button><input type="hidden" name="screenshots[]" value="' + res.data.url + '">';
                        list.appendChild(div);
                        markDirty();
                    },
                    function(msg) {
                        completed++;
                        if (completed >= pending) showUploadProgress('shotProgress', 'shotProgressText', false);
                        showToast(msg, 'error');
                    }
                );
            });
            input.value = '';
        };

        window.removeScreenshot = function(btn) {
            btn.parentElement.remove();
            markDirty();
        };

        function getScreenshots() {
            var inputs = document.querySelectorAll('input[name="screenshots[]"]');
            return Array.prototype.map.call(inputs, function(inp, i) {
                return { url: inp.value, sort: i + 1 };
            });
        }

        function clearErrors() {
            var errs = document.querySelectorAll('.form-error');
            for (var i = 0; i < errs.length; i++) { errs[i].style.display = 'none'; errs[i].textContent = ''; }
            var inputs = document.querySelectorAll('.form-input.error, .form-select.error, .form-textarea.error');
            for (var j = 0; j < inputs.length; j++) { inputs[j].classList.remove('error'); }
        }

        function showError(id, msg) {
            var el = document.getElementById(id);
            if (el) { el.style.display = 'block'; el.textContent = msg; }
        }

        function markFieldError(errId, inputId) {
            showError(errId, '');
            var inp = document.getElementById(inputId);
            if (inp) inp.classList.add('error');
        }

        // 完整字段名到错误元素ID和输入框ID的映射
        var fieldMap = {
            name: { err: 'errName', inp: 'inpName' },
            slug: { err: 'errSlug', inp: 'inpSlug' },
            category_id: { err: 'errCategory', inp: 'inpCategory' },
            platform: { err: 'errPlatform', inp: 'inpPlatform' },
            icon: { inp: 'inpIcon' },
            summary: { inp: 'inpSummary' },
            description: { inp: 'inpDescription' },
            has_source_code: { inp: 'inpHasSource' },
            open_source_license: { inp: 'inpLicense' },
            dev_language: { inp: 'inpDevLang' },
            dev_environment: { inp: 'inpDevEnv' },
            compile_guide: { inp: 'inpCompileGuide' },
            source_usage_guide: { inp: 'inpSourceGuide' },
            website: { inp: 'inpWebsite' },
            demo_url: { inp: 'inpDemoUrl' },
            video_url: { inp: 'inpVideoUrl' },
            supported_languages: { inp: 'inpLanguages' },
            disclaimer: { inp: 'inpDisclaimer' },
            tags: { inp: 'inpTags' },
            status: { inp: 'inpStatus' },
            screenshots: {}
        };

        // 前端校验
        function validateForm() {
            var valid = true;
            clearErrors();

            var name = document.getElementById('inpName').value.trim();
            if (!name) {
                markFieldError('errName', 'inpName');
                showError('errName', '请输入软件名称');
                valid = false;
            } else if (name.length > 150) {
                markFieldError('errName', 'inpName');
                showError('errName', '软件名称不能超过150个字符');
                valid = false;
            }

            var slug = document.getElementById('inpSlug').value.trim();
            if (!slug) {
                markFieldError('errSlug', 'inpSlug');
                showError('errSlug', '请输入软件标识');
                valid = false;
            } else if (!/^[a-zA-Z0-9][a-zA-Z0-9\-]*[a-zA-Z0-9]$/.test(slug)) {
                markFieldError('errSlug', 'inpSlug');
                showError('errSlug', '标识只能包含英文、数字和连字符，且不能以连字符开头或结尾');
                valid = false;
            }

            var categoryId = document.getElementById('inpCategory').value;
            if (!categoryId) {
                markFieldError('errCategory', 'inpCategory');
                showError('errCategory', '请选择所属分类');
                valid = false;
            }

            var platform = document.getElementById('inpPlatform').value;
            if (!platform) {
                markFieldError('errPlatform', 'inpPlatform');
                showError('errPlatform', '请选择运行平台');
                valid = false;
            }

            // URL 格式校验（非必填，但填了要校验格式）
            var urlFields = [
                { id: 'inpWebsite', name: '官网地址' },
                { id: 'inpDemoUrl', name: '演示地址' },
                { id: 'inpVideoUrl', name: '视频地址' }
            ];
            var urlPattern = /^https?:\/\/.+/i;
            for (var i = 0; i < urlFields.length; i++) {
                var val = document.getElementById(urlFields[i].id).value.trim();
                if (val && !urlPattern.test(val)) {
                    showToast(urlFields[i].name + '格式不正确，请以 http:// 或 https:// 开头', 'error');
                    document.getElementById(urlFields[i].id).classList.add('error');
                    valid = false;
                }
            }

            return valid;
        }

        window.submitForm = function() {
            if (!validateForm()) return;
            clearErrors();

            var id = document.getElementById('softwareId').value;
            var isEdit = !!id;

            var body = {
                name: document.getElementById('inpName').value.trim(),
                slug: document.getElementById('inpSlug').value.trim(),
                category_id: document.getElementById('inpCategory').value,
                platform: document.getElementById('inpPlatform').value,
                icon: document.getElementById('inpIcon').value,
                summary: document.getElementById('inpSummary').value.trim(),
                description: document.getElementById('inpDescription').value,
                has_source_code: document.getElementById('inpHasSource').checked ? '1' : '0',
                open_source_license: document.getElementById('inpLicense').value,
                dev_language: document.getElementById('inpDevLang').value.trim(),
                dev_environment: document.getElementById('inpDevEnv').value.trim(),
                compile_guide: document.getElementById('inpCompileGuide').value,
                source_usage_guide: document.getElementById('inpSourceGuide').value,
                website: document.getElementById('inpWebsite').value.trim(),
                demo_url: document.getElementById('inpDemoUrl').value.trim(),
                video_url: document.getElementById('inpVideoUrl').value.trim(),
                supported_languages: document.getElementById('inpLanguages').value.trim(),
                disclaimer: document.getElementById('inpDisclaimer').value,
                tags: document.getElementById('inpTags').value.trim(),
                status: document.getElementById('inpStatus').value,
                screenshots: getScreenshots()
            };

            var url = isEdit ? apiBase + '/developer/software/' + id : apiBase + '/developer/software';
            var method = isEdit ? 'PUT' : 'POST';

            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = '保存中...';

            isSubmitting = true;

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(body)
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                btn.disabled = false;
                btn.textContent = '保存';
                isSubmitting = false;
                if (res.code !== 0) {
                    // 后端校验错误 - 完整映射所有可能字段
                    if (res.errors) {
                        Object.keys(res.errors).forEach(function(k) {
                            var fieldInfo = fieldMap[k];
                            if (fieldInfo && fieldInfo.err) {
                                showError(fieldInfo.err, res.errors[k][0]);
                                if (fieldInfo.inp) document.getElementById(fieldInfo.inp).classList.add('error');
                            } else if (fieldInfo && fieldInfo.inp) {
                                // 无专属错误元素，用Toast显示
                                showToast(res.errors[k][0], 'error');
                                document.getElementById(fieldInfo.inp).classList.add('error');
                            } else {
                                // 未知字段，通用Toast
                                showToast(res.errors[k][0], 'error');
                            }
                        });
                    }
                    showToast(res.msg || '保存失败', 'error');
                    return;
                }
                showToast(res.msg || '保存成功');
                setTimeout(function() {
                    isSubmitting = true;
                    location.href = '{{ boxcode_url("/user/developer/software") }}';
                }, 800);
            })
            .catch(function() {
                btn.disabled = false;
                btn.textContent = '保存';
                isSubmitting = false;
                showToast('网络错误，请重试', 'error');
            });
        };

        // 点击上传区域触发文件选择
        document.getElementById('iconUpload').addEventListener('click', function(e) {
            if (e.target.closest('.upload-preview-remove')) return;
            this.querySelector('input[type="file"]').click();
        });
        document.getElementById('shotUpload').addEventListener('click', function() {
            this.querySelector('input[type="file"]').click();
        });

        // 初始化源码区域显示
        toggleSourceSection();
    })();
    </script>
</body>
</html>