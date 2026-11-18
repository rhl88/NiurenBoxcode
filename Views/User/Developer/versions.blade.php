<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>版本管理 - {{ $software->name }} - {{ config('apps.niuren.boxcode.site_name', '盒码') }}</title>
    <meta name="description" content="软件版本管理">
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
            --shadow-lg: 0 10px 40px rgba(15,23,42,.15);
            --radius: 10px; --radius-lg: 16px; --radius-full: 999px;
            --ease-out: cubic-bezier(.16,1,.3,1); --dur: .28s;
            --max-width: 1200px; --header-height: 64px;
            --bg-alpha: rgba(255,255,255,.95); --danger-hover: #b91c1c; --modal-overlay: rgba(15,23,42,.5);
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
        .page-head-inner{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px}
        .page-head-info{display:flex;align-items:center;gap:14px}
        .page-head-icon{width:48px;height:48px;border-radius:10px;background:var(--bg-muted);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0}
        .page-head-icon img{width:100%;height:100%;object-fit:cover}
        .page-head-icon i{font-size:24px;color:var(--text-light)}
        .page-head h1{font-size:20px;font-weight:700}
        .page-head-sub{font-size:13px;color:var(--text-third);margin-top:2px}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;border-radius:var(--radius);font-size:14px;font-weight:500;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;border:none}
        .btn-primary{background:var(--primary);color:var(--bg)}
        .btn-primary:hover{background:var(--primary-dark)}
        .btn-outline{background:var(--bg);color:var(--text-secondary);border:1px solid var(--border)}
        .btn-outline:hover{background:var(--bg-muted)}
        .btn-sm{padding:5px 14px;font-size:12px;border-radius:6px}
        .btn-danger-sm{background:var(--danger);color:var(--bg);padding:5px 14px;font-size:12px;border-radius:6px;border:none;font-family:inherit;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s}
        .btn-danger-sm:hover{background:var(--danger-hover)}

        .table-wrap{background:var(--bg);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;margin-top:20px}
        .table{width:100%;border-collapse:collapse}
        .table th{padding:12px 16px;text-align:left;font-size:12px;font-weight:600;color:var(--text-third);text-transform:uppercase;letter-spacing:.5px;background:var(--bg-gray);border-bottom:1px solid var(--border);white-space:nowrap}
        .table td{padding:14px 16px;font-size:13px;border-bottom:1px solid var(--border);vertical-align:middle}
        .table tr:last-child td{border-bottom:none}
        .table tr:hover td{background:var(--primary-lighter)}

        .badge{display:inline-block;padding:3px 10px;border-radius:var(--radius-full);font-size:12px;font-weight:500}
        .badge-success{background:var(--success-light);color:var(--success)}
        .badge-warning{background:var(--warning-light);color:var(--warning)}
        .badge-danger{background:var(--danger-light);color:var(--danger)}
        .badge-gray{background:var(--bg-muted);color:var(--text-third)}
        .badge-blue{background:var(--primary-light);color:var(--primary)}
        .badge-current{background:var(--primary);color:var(--bg);font-size:11px;padding:2px 8px}

        .actions{display:flex;gap:8px}
        .changelog-cell{max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .changelog-cell:hover{white-space:normal;overflow:visible;cursor:pointer}

        .empty-state{padding:60px 20px;text-align:center}
        .empty-state i{font-size:48px;color:var(--text-light);margin-bottom:16px}
        .empty-state p{color:var(--text-secondary);margin-bottom:20px;font-size:15px}

        /* 模态框 */
        .modal-overlay{position:fixed;inset:0;z-index:2000;background:var(--modal-overlay);display:flex;align-items:center;justify-content:center;padding:20px;animation:fadeIn .2s}
        .modal{background:var(--bg);border-radius:var(--radius-lg);width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-lg);animation:slideUp .25s var(--ease-out)}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        @keyframes slideUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
        .modal-header{padding:20px 24px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
        .modal-header h3{font-size:17px;font-weight:700}
        .modal-close{width:32px;height:32px;border-radius:50%;border:none;background:var(--bg-muted);display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--text-third);transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s}
        .modal-close:hover{background:var(--border);color:var(--text)}
        .modal-body{padding:24px}
        .modal-footer{padding:16px 24px 20px;display:flex;justify-content:flex-end;gap:12px}

        .form-group{margin-bottom:18px}
        .form-group:last-child{margin-bottom:0}
        .form-label{display:block;font-size:13px;font-weight:600;color:var(--text-secondary);margin-bottom:6px}
        .form-label .required{color:var(--danger);margin-left:2px}
        .form-label .hint{font-weight:400;color:var(--text-light);font-size:12px}
        .form-input,.form-textarea{width:100%;padding:9px 14px;border:1px solid var(--border);border-radius:8px;font-size:14px;font-family:inherit;color:var(--text);outline:none;transition:border-color .2s;background:var(--bg)}
        .form-input:focus,.form-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(var(--primary-rgb),.1)}
        .form-textarea{resize:vertical;min-height:80px}
        .form-hint{font-size:12px;color:var(--text-light);margin-top:4px}
        .form-error{font-size:12px;color:var(--danger);margin-top:4px;display:none}

        .upload-row{display:flex;align-items:center;gap:12px;margin-bottom:8px}
        .upload-btn{padding:7px 16px;font-size:13px;border-radius:8px;border:2px dashed var(--border);background:var(--bg-muted);color:var(--text-secondary);cursor:pointer;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;white-space:nowrap;font-family:inherit}
        .upload-btn:hover{border-color:var(--primary);color:var(--primary)}
        .upload-info{font-size:12px;color:var(--text-third);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .upload-info .size{color:var(--text-light)}
        .upload-clear{color:var(--danger);font-size:14px;cursor:pointer;flex-shrink:0;display:none}
        .upload-done .upload-clear{display:inline}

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

        .pagination-bar{display:flex;justify-content:center;align-items:center;gap:6px;padding:24px 0 8px}
        .page-btn{min-width:36px;height:36px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:8px;font-size:13px;transition:background-color .2s,color .2s,border-color .2s,opacity .2s,transform .2s;background:var(--bg);font-family:inherit;padding:0 10px}
        .page-btn:hover:not(:disabled){background:var(--bg-muted);border-color:var(--border-strong)}
        .page-btn.active{background:var(--primary);color:var(--bg);border-color:var(--primary)}
        .page-btn:disabled{opacity:.4;cursor:not-allowed}
        .page-nav{font-size:16px;font-weight:600}

        /* 骨架屏 */
        .skeleton{background:linear-gradient(90deg,var(--bg-muted) 25%,var(--border) 37%,var(--bg-muted) 63%);background-size:400% 100%;animation:skeleton-loading 1.4s ease infinite;border-radius:6px}
        @keyframes skeleton-loading{0%{background-position:100% 50%}100%{background-position:0 50%}}
        .skeleton-row{height:56px;border-bottom:1px solid var(--border)}
        .skeleton-row:last-child{border-bottom:none}
        .skeleton-cell{padding:14px 16px}
        .skeleton-bar{height:14px;border-radius:4px}

        /* 重试提示 */
        .retry-hint{display:none;text-align:center;padding:20px 0;color:var(--text-third);font-size:13px}
        .retry-hint .btn-retry{display:inline-flex;align-items:center;gap:4px;margin-left:8px;padding:5px 16px;border-radius:var(--radius-full);border:1px solid var(--border);background:var(--bg);color:var(--primary);font-size:13px;cursor:pointer;font-family:inherit}
        .retry-hint .btn-retry:hover{background:var(--primary-lighter)}

        /* 模态框内上传进度 */
        .modal-upload-progress{margin-top:8px;height:6px;background:var(--bg-muted);border-radius:3px;overflow:hidden;display:none}
        .modal-upload-progress-bar{height:100%;background:var(--primary);border-radius:3px;transition:width .3s;width:0}

        .footer{margin-top:40px;border-top:1px solid var(--border);background:var(--bg);padding:24px 0}
        .footer-inner{max-width:1200px;margin:0 auto;padding:0 20px;text-align:center}
        .footer-links{display:flex;justify-content:center;gap:24px;margin-bottom:12px;flex-wrap:wrap}
        .footer-links a{font-size:13px;color:var(--text-third);transition:color .2s}
        .footer-links a:hover{color:var(--primary)}
        .footer-copyright{font-size:12px;color:var(--text-light)}

        @media (max-width:768px){.header{backdrop-filter:none;background:var(--bg)}
            .header-nav{display:none}
            .table{display:block;overflow-x:auto}
            .actions{flex-wrap:wrap}
            .modal{max-width:95vw}
            .page-head h1{font-size:16px}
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
                    <span>版本管理</span>
                </div>
            </div>
        </div>

        <div class="page-head">
            <div class="container">
                <div class="page-head-inner">
                    <div class="page-head-info">
                        <div class="page-head-icon">
                            @if($software->icon)
                                <img src="{{ $software->icon }}" alt="{{ $software->name }}">
                            @else
                                <i class="fa fa-cube"></i>
                            @endif
                        </div>
                        <div>
                            <h1>{{ $software->name }}</h1>
                            <div class="page-head-sub">版本管理 · 共 {{ $software->versions_count ?? 0 }} 个版本</div>
                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="openVersionDialog()"><i class="fa fa-plus"></i> 新增版本</button>
                </div>
            </div>
        </div>

        <div class="section" style="padding:0 0 40px">
            <div class="container">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>版本号</th>
                                <th>安装包文件</th>
                                <th>源码文件</th>
                                <th>更新日志</th>
                                <th>审核</th>
                                <th>下载</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr class="skeleton-row"><td class="skeleton-cell" colspan="7"><span class="skeleton skeleton-bar" style="display:inline-block;width:75%;"></span><br><span class="skeleton skeleton-bar" style="display:inline-block;width:40%;margin-top:8px;"></span></td></tr>
                            <tr class="skeleton-row"><td class="skeleton-cell" colspan="7"><span class="skeleton skeleton-bar" style="display:inline-block;width:65%;"></span><br><span class="skeleton skeleton-bar" style="display:inline-block;width:35%;margin-top:8px;"></span></td></tr>
                            <tr class="skeleton-row"><td class="skeleton-cell" colspan="7"><span class="skeleton skeleton-bar" style="display:inline-block;width:70%;"></span><br><span class="skeleton skeleton-bar" style="display:inline-block;width:42%;margin-top:8px;"></span></td></tr>
                            <tr class="skeleton-row"><td class="skeleton-cell" colspan="7"><span class="skeleton skeleton-bar" style="display:inline-block;width:68%;"></span><br><span class="skeleton skeleton-bar" style="display:inline-block;width:38%;margin-top:8px;"></span></td></tr>
                        </tbody>
                    </table>
                    <div class="empty-state" id="emptyState" style="display:none">
                        <i class="fa fa-code-fork"></i>
                        <p>暂无版本，请上传第一个版本</p>
                        <button class="btn btn-primary" onclick="openVersionDialog()">新增版本</button>
                    </div>
                    <div class="retry-hint" id="retryHint">
                        数据加载失败 <button class="btn-retry" onclick="loadList(1)"><i class="fa fa-refresh"></i> 重试</button>
                    </div>
                </div>
                <div class="pagination-bar" id="paginationBar"></div>
            </div>
        </div>
    </main>

    {{-- 版本编辑对话框 --}}
    <div class="modal-overlay" id="versionModal" style="display:none" role="dialog" onclick="if(event.target===this) closeVersionDialog()">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle">新增版本</h3>
                <button class="modal-close" onclick="closeVersionDialog()">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editVersionId">
                <div class="form-group">
                    <label class="form-label">版本号 <span class="required">*</span></label>
                    <input type="text" class="form-input" id="inpVersionNo" maxlength="50" placeholder="如 v1.0.0 或 2.1.0-beta">
                    <div class="form-error" id="errVersionNo"></div>
                </div>
                <div class="form-group">
                    <label class="form-label">安装包文件 <span class="hint">(exe/dmg/apk/zip 等)</span></label>
                    <div class="upload-row" id="fileUploadRow">
                        <button class="upload-btn" onclick="document.getElementById('fileInput').click()"><i class="fa fa-upload"></i> 选择文件</button>
                        <span class="upload-info" id="fileInfo">
                            <span id="fileInfoName">未选择文件</span>
                            <span class="size" id="fileInfoSize"></span>
                        </span>
                        <i class="fa fa-times-circle upload-clear" id="fileClear" onclick="clearFile()"></i>
                    </div>
                    <input type="file" id="fileInput" style="display:none" onchange="handleFileUpload(this, 'file')">
                    <input type="hidden" id="inpFilePath">
                    <input type="hidden" id="inpFileName">
                    <input type="hidden" id="inpFileSize">
                    <input type="hidden" id="inpFileHash">
                    <div class="modal-upload-progress" id="fileProgress"><div class="modal-upload-progress-bar" id="fileProgressBar"></div></div>
                    <div class="form-hint">支持所有文件类型，单文件 ≤ 500MB</div>
                </div>
                @if($software->has_source_code)
                <div class="form-group">
                    <label class="form-label">源码文件 <span class="hint">(zip/tar.gz 等)</span></label>
                    <div class="upload-row" id="sourceUploadRow">
                        <button class="upload-btn" onclick="document.getElementById('sourceInput').click()"><i class="fa fa-upload"></i> 选择源码</button>
                        <span class="upload-info" id="sourceInfo">
                            <span id="sourceInfoName">未选择文件</span>
                            <span class="size" id="sourceInfoSize"></span>
                        </span>
                        <i class="fa fa-times-circle upload-clear" id="sourceClear" onclick="clearSource()"></i>
                    </div>
                    <input type="file" id="sourceInput" style="display:none" onchange="handleFileUpload(this, 'source')">
                    <input type="hidden" id="inpSourcePath">
                    <input type="hidden" id="inpSourceName">
                    <input type="hidden" id="inpSourceSize">
                    <input type="hidden" id="inpSourceHash">
                    <div class="modal-upload-progress" id="sourceProgress"><div class="modal-upload-progress-bar" id="sourceProgressBar"></div></div>
                    <div class="form-hint" style="font-size:12px;color:var(--text-light);margin-top:6px;">
                        <i class="fa fa-info-circle"></i> 源码包须为 zip/tar.gz 等归档格式，须包含 README.md、LICENSE、依赖清单文件，不得包含 node_modules、vendor、dist、exe/dll 等编译产物。
                    </div>
                </div>
                @endif
                <div class="form-group">
                    <label class="form-label">更新日志</label>
                    <textarea class="form-textarea" id="inpChangelog" placeholder="描述此版本的更新内容..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeVersionDialog()">取消</button>
                <button class="btn btn-primary" id="versionSubmitBtn" onclick="submitVersion()">保存</button>
            </div>
        </div>
    </div>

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
        var softwareId = {{ $software->id }};
        var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        var isAuthError = false;

        function formatSize(bytes) {
            if (!bytes || bytes === 0) return '';
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            if (bytes < 1024 * 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            return (bytes / (1024 * 1024 * 1024)).toFixed(2) + ' GB';
        }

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

        // 带进度的上传
        function uploadWithProgress(url, file, onProgress, onComplete, onError, fileType) {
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
            if (fileType) fd.append('file_type', fileType);
            xhr.send(fd);
        }

        function showUploadProgress(barId, show) {
            document.getElementById(barId).style.display = show ? 'block' : 'none';
        }

        function updateUploadProgress(barId, pct) {
            document.getElementById(barId).style.width = pct + '%';
        }

        // 版本号校验
        function validateVersionNo(versionNo) {
            if (!versionNo) return '请输入版本号';
            // 支持 v1.0.0 / 1.0.0 / v1.0.0-beta / 1.0.0-beta.1 等格式
            var pattern = /^v?\d+\.\d+\.\d+(-[a-zA-Z0-9\.]+)?$/;
            if (!pattern.test(versionNo)) return '版本号格式不正确，请使用如 v1.0.0 或 1.0.0-beta 的格式';
            return null;
        }

        // ===== 列表加载 =====
        var isLoading = false;

        function loadList(page) {
            if (isLoading) return;
            isLoading = true;
            page = page || 1;
            hideRetryHint();
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('paginationBar').innerHTML = '';

            fetch(apiBase + '/developer/software/' + softwareId + '/versions?page=' + page + '&limit=20')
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
                        showToast(res.msg || '加载失败', 'error');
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
                        var fileCell = item.file_name
                            ? '<div>' + item.file_name + '</div><div style="font-size:12px;color:var(--text-light)">' + formatSize(item.file_size) + '</div>'
                            : '<span style="color:var(--text-light)">-</span>';
                        var sourceCell = item.source_file_name
                            ? '<div>' + item.source_file_name + '</div><div style="font-size:12px;color:var(--text-light)">' + formatSize(item.source_file_size) + '</div>'
                            : '<span style="color:var(--text-light)">-</span>';
                        var changelog = item.changelog
                            ? '<span class="changelog-cell" title="' + item.changelog.replace(/"/g, '&quot;') + '">' + item.changelog + '</span>'
                            : '-';
                        var versionLabel = item.version_no;
                        if (item.is_current) versionLabel += ' <span class="badge badge-current">当前</span>';

                        html += '<tr>' +
                            '<td>' + versionLabel + '</td>' +
                            '<td>' + fileCell + '</td>' +
                            '<td>' + sourceCell + '</td>' +
                            '<td>' + changelog + '</td>' +
                            '<td>' + auditBadge(item.audit_status) + '</td>' +
                            '<td>' + formatNum(item.download_count) + '</td>' +
                            '<td><div class="actions">' +
                                '<button class="btn btn-outline btn-sm" onclick="editVersion(' + item.id + ', \'' + item.version_no + '\', \'' + (item.file_name||'') + '\', ' + (item.file_size||0) + ', \'' + (item.file_path||'') + '\', \'' + (item.file_hash||'') + '\', \'' + (item.source_file_name||'') + '\', ' + (item.source_file_size||0) + ', \'' + (item.source_file_path||'') + '\', \'' + (item.source_file_hash||'') + '\', \'' + (item.changelog ? item.changelog.replace(/'/g, "\\'").replace(/\n/g, '\\n') : '') + '\')"><i class="fa fa-edit"></i> 编辑</button>' +
                                '<button class="btn btn-danger-sm" onclick="deleteVersion(' + item.id + ', \'' + item.version_no + '\')"><i class="fa fa-trash"></i> 删除</button>' +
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
            if (last <= 1) {
                document.getElementById('paginationBar').innerHTML = '';
                return;
            }
            var html = '';
            // 上一页
            html += '<button class="page-btn page-nav" aria-label="上一页" onclick="loadList(' + (current - 1) + ')"' + (current <= 1 ? ' disabled' : '') + '><i class="fa fa-angle-left"></i></button>';
            // 页码
            for (var i = 1; i <= last; i++) {
                html += '<button class="page-btn' + (i === current ? ' active' : '') + '"' + (i === current ? ' aria-current="page"' : '') + ' aria-label="第' + i + '页" onclick="loadList(' + i + ')">' + i + '</button>';
            }
            // 下一页
            html += '<button class="page-btn page-nav" aria-label="下一页" onclick="loadList(' + (current + 1) + ')"' + (current >= last ? ' disabled' : '') + '><i class="fa fa-angle-right"></i></button>';
            document.getElementById('paginationBar').innerHTML = html;
        }

        // ===== 文件上传（带进度） =====
        window.handleFileUpload = function(input, type) {
            var file = input.files[0];
            if (!file) return;
            if (file.size > 500 * 1024 * 1024) { showToast('文件不能超过500MB', 'error'); return; }

            var prefix = type === 'source' ? 'source' : 'file';
            var infoEl = document.getElementById(prefix + 'Info');
            var infoNameEl = document.getElementById(prefix + 'InfoName');
            var infoSizeEl = document.getElementById(prefix + 'InfoSize');
            var uploadRow = document.getElementById(prefix + 'UploadRow');
            var progressBarId = prefix + 'ProgressBar';
            var progressId = prefix + 'Progress';

            infoNameEl.textContent = '上传中...';
            infoSizeEl.textContent = '';
            showUploadProgress(progressId, true);

            uploadWithProgress(
                apiBase + '/developer/upload-file',
                file,
                function(pct) { updateUploadProgress(progressBarId, pct); },
                function(res) {
                    showUploadProgress(progressId, false);
                    if (res.code !== 0) { showToast(res.msg || '上传失败', 'error'); infoNameEl.textContent = '上传失败'; return; }
                    document.getElementById('inp' + (type === 'source' ? 'Source' : 'File') + 'Path').value = res.data.url;
                    document.getElementById('inp' + (type === 'source' ? 'Source' : 'File') + 'Name').value = res.data.name;
                    document.getElementById('inp' + (type === 'source' ? 'Source' : 'File') + 'Size').value = res.data.size;
                    document.getElementById('inp' + (type === 'source' ? 'Source' : 'File') + 'Hash').value = res.data.hash;
                    infoNameEl.textContent = res.data.name;
                    infoSizeEl.textContent = formatSize(res.data.size);
                    uploadRow.classList.add('upload-done');
                },
                function(msg) {
                    showUploadProgress(progressId, false);
                    showToast(msg, 'error');
                    infoNameEl.textContent = '上传失败';
                },
                type
            );
        };

        window.clearFile = function() {
            document.getElementById('inpFilePath').value = '';
            document.getElementById('inpFileName').value = '';
            document.getElementById('inpFileSize').value = '';
            document.getElementById('inpFileHash').value = '';
            document.getElementById('fileInfoName').textContent = '未选择文件';
            document.getElementById('fileInfoSize').textContent = '';
            document.getElementById('fileUploadRow').classList.remove('upload-done');
        };

        window.clearSource = function() {
            document.getElementById('inpSourcePath').value = '';
            document.getElementById('inpSourceName').value = '';
            document.getElementById('inpSourceSize').value = '';
            document.getElementById('inpSourceHash').value = '';
            document.getElementById('sourceInfoName').textContent = '未选择文件';
            document.getElementById('sourceInfoSize').textContent = '';
            document.getElementById('sourceUploadRow').classList.remove('upload-done');
        };

        // ===== 对话框 =====
        window.openVersionDialog = function() {
            document.getElementById('editVersionId').value = '';
            document.getElementById('modalTitle').textContent = '新增版本';
            document.getElementById('inpVersionNo').value = '';
            document.getElementById('inpChangelog').value = '';
            clearFile();
            clearSource();
            document.getElementById('versionModal').style.display = 'flex';
        };

        window.closeVersionDialog = function() {
            document.getElementById('versionModal').style.display = 'none';
        };

        // 编辑版本 - 填充现有数据
        window.editVersion = function(id, versionNo, fileName, fileSize, filePath, fileHash, sourceName, sourceSize, sourcePath, sourceHash, changelog) {
            document.getElementById('editVersionId').value = id;
            document.getElementById('modalTitle').textContent = '编辑版本';
            document.getElementById('inpVersionNo').value = versionNo;
            document.getElementById('inpChangelog').value = changelog ? changelog.replace(/\\n/g, '\n') : '';

            // 填充文件信息
            if (filePath) {
                document.getElementById('inpFilePath').value = filePath;
                document.getElementById('inpFileName').value = fileName;
                document.getElementById('inpFileSize').value = fileSize;
                document.getElementById('inpFileHash').value = fileHash;
                document.getElementById('fileInfoName').textContent = fileName || filePath.split('/').pop();
                document.getElementById('fileInfoSize').textContent = formatSize(fileSize);
                document.getElementById('fileUploadRow').classList.add('upload-done');
            } else {
                clearFile();
            }

            // 填充源码信息
            if (sourcePath) {
                document.getElementById('inpSourcePath').value = sourcePath;
                document.getElementById('inpSourceName').value = sourceName;
                document.getElementById('inpSourceSize').value = sourceSize;
                document.getElementById('inpSourceHash').value = sourceHash;
                document.getElementById('sourceInfoName').textContent = sourceName || sourcePath.split('/').pop();
                document.getElementById('sourceInfoSize').textContent = formatSize(sourceSize);
                document.getElementById('sourceUploadRow').classList.add('upload-done');
            } else {
                clearSource();
            }

            document.getElementById('versionModal').style.display = 'flex';
        };

        // ===== 提交版本（含版本号校验） =====
        var isSubmitting = false;

        window.submitVersion = function() {
            if (isSubmitting) return;
            var versionId = document.getElementById('editVersionId').value;
            var isEdit = !!versionId;

            var body = {
                version_no: document.getElementById('inpVersionNo').value.trim(),
                file_path: document.getElementById('inpFilePath').value,
                file_name: document.getElementById('inpFileName').value,
                file_size: document.getElementById('inpFileSize').value || 0,
                file_hash: document.getElementById('inpFileHash').value,
                source_file_path: document.getElementById('inpSourcePath').value,
                source_file_name: document.getElementById('inpSourceName').value,
                source_file_size: document.getElementById('inpSourceSize').value || 0,
                source_file_hash: document.getElementById('inpSourceHash').value,
                changelog: document.getElementById('inpChangelog').value
            };

            // 版本号前端校验
            var verr = validateVersionNo(body.version_no);
            if (verr) { showToast(verr, 'error'); return; }

            // Changelog 前端校验
            if (!body.changelog || body.changelog.trim().length < 10) {
                showToast('更新日志不能为空且不少于10个字符', 'error'); return;
            }

            var url = isEdit
                ? apiBase + '/developer/software/' + softwareId + '/versions/' + versionId
                : apiBase + '/developer/software/' + softwareId + '/versions';
            var method = isEdit ? 'PUT' : 'POST';

            isSubmitting = true;
            var btn = document.getElementById('versionSubmitBtn');
            btn.disabled = true;
            btn.textContent = '保存中...';

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(body)
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                isSubmitting = false;
                btn.disabled = false;
                btn.textContent = '保存';
                if (res.code !== 0) {
                    if (res.errors && res.errors.version_no) {
                        showToast(res.errors.version_no[0], 'error');
                    } else {
                        showToast(res.msg || '保存失败', 'error');
                    }
                    return;
                }
                showToast(res.msg || '保存成功');
                closeVersionDialog();
                loadList(1);
            })
            .catch(function(){
                isSubmitting = false;
                btn.disabled = false;
                btn.textContent = '保存';
                showToast('网络错误，请重试', 'error');
            });
        };

        // ===== 删除版本 =====
        var isDeleting = false;

        window.deleteVersion = function(id, versionNo) {
            if (isDeleting) return;
            showConfirm('确定要删除版本 ' + versionNo + ' 吗？\n注意：当前版本不可删除。', { title: '删除版本', okText: '删除' }).then(function(confirmed) {
                if (!confirmed) return;
            isDeleting = true;
            fetch(apiBase + '/developer/software/' + softwareId + '/versions/' + id, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(function(r){ return r.json(); })
            .then(function(res){
                isDeleting = false;
                if (res.code !== 0) { showToast(res.msg || '删除失败', 'error'); return; }
                showToast(res.msg || '删除成功');
                loadList(1);
            })
            .catch(function(){
                isDeleting = false;
                showToast('网络错误，请重试', 'error');
            });
            });
        };

        loadList(1);
    })();
    </script>
</body>
</html>