<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>盒码 · 软件审核</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .audit-wrap { padding: 20px; height: 100vh; overflow-y: auto; }
        .layui-card-header { font-weight: bold; }
        .info-row { display: flex; flex-wrap: wrap; gap: 4px 24px; }
        .info-item { min-width: 180px; margin-bottom: 8px; }
        .info-item label { color: var(--text-third); display: inline-block; min-width: 80px; }
        .info-item span { color: var(--text-primary); }
        .description-block { background: var(--bg-muted); border: 1px solid var(--border); border-radius: 4px; padding: 15px; line-height: 1.8; white-space: pre-wrap; word-break: break-all; color: var(--text-primary); max-height: 300px; overflow-y: auto; }
        .layui-form-label { white-space: nowrap; }
        .screenshot-gallery { display: flex; flex-wrap: wrap; gap: 10px; }
        .screenshot-gallery img { width: 160px; height: 120px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); cursor: pointer; }
        .screenshot-gallery img:hover { border-color: var(--primary); }
        .icon-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); }
    </style>
</head>
<body>
<div class="audit-wrap">

    {{-- 返回按钮 --}}
    <div style="margin-bottom:15px;">
        <button type="button" class="layui-btn layui-btn-sm" onclick="closeWin()"><i class="fa fa-arrow-left"></i> 返回</button>
    </div>

    {{-- 软件基本信息卡 --}}
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-info-circle"></i> 软件基本信息</div>
        <div class="layui-card-body">
            <div class="info-row">
                <div class="info-item">
                    <label>软件名称：</label>
                    <span>{{ $software->name }}</span>
                </div>
                <div class="info-item">
                    <label>唯一标识：</label>
                    <span>{{ $software->slug ?: '-' }}</span>
                </div>
                <div class="info-item">
                    <label>所属分类：</label>
                    <span>{{ $software->category->name ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <label>所属平台：</label>
                    <span>
                        @php
                        $platformMap = ['pc' => 'PC', 'mobile' => '移动', 'web' => 'Web', 'other' => '其他'];
                        @endphp
                        {{ $platformMap[$software->platform] ?? $software->platform ?? '-' }}
                    </span>
                </div>
                <div class="info-item">
                    <label>开发者：</label>
                    <span>{{ $software->developer->name ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <label>当前状态：</label>
                    <span>
                        @if($software->status == 1)
                        <span class="layui-badge layui-bg-green">已发布</span>
                        @else
                        <span class="layui-badge layui-bg-gray">已下架</span>
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <label>审核状态：</label>
                    <span>
                        @php
                        $auditMap = [0 => ['label' => '待审核', 'cls' => 'layui-bg-orange'], 1 => ['label' => '已通过', 'cls' => 'layui-bg-green'], 2 => ['label' => '已驳回', 'cls' => 'layui-bg-red']];
                        $audit = $auditMap[$software->audit_status] ?? ['label' => '未知', 'cls' => 'layui-bg-gray'];
                        @endphp
                        <span class="layui-badge {{ $audit['cls'] }}">{{ $audit['label'] }}</span>
                    </span>
                </div>
                <div class="info-item">
                    <label>下载次数：</label>
                    <span>{{ $software->download_count }}</span>
                </div>
                <div class="info-item">
                    <label>浏览次数：</label>
                    <span>{{ $software->view_count }}</span>
                </div>
                <div class="info-item">
                    <label>评分：</label>
                    <span>
                        @if($software->rating_count > 0)
                        {{ number_format($software->rating_avg, 1) }} ({{ $software->rating_count }}人)
                        @else
                        暂无评分
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <label>创建时间：</label>
                    <span>{{ $software->create_time?->format('Y-m-d H:i:s') ?? '-' }}</span>
                </div>
                @if($software->website)
                <div class="info-item">
                    <label>官网地址：</label>
                    <span><a href="{{ $software->website }}" target="_blank" style="color:var(--primary);">{{ $software->website }}</a></span>
                </div>
                @endif
                @if($software->open_source_url)
                <div class="info-item">
                    <label>开源地址：</label>
                    <span><a href="{{ $software->open_source_url }}" target="_blank" style="color:var(--primary);">{{ $software->open_source_url }}</a></span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- 软件描述 --}}
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-align-left"></i> 软件描述</div>
        <div class="layui-card-body">
            @if($software->summary)
            <div style="margin-bottom:12px;"><label style="color:var(--text-third);">简介：</label><span style="color:var(--text-primary);">{{ $software->summary }}</span></div>
            @endif
            <label style="color:var(--text-third);">详细介绍：</label>
            <div class="description-block" style="margin-top:6px;">{{ $software->description ?: '暂无描述' }}</div>
        </div>
    </div>

    {{-- 图标与截图 --}}
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-image"></i> 图标与截图</div>
        <div class="layui-card-body">
            <div class="info-row">
                <div class="info-item" style="min-width:auto;">
                    <label>图标：</label>
                    <span>
                        @if($software->icon)
                        <div class="icon-preview"><img src="{{ $software->icon }}" alt="图标"></div>
                        @else
                        <span class="layui-badge layui-bg-gray">未设置</span>
                        @endif
                    </span>
                </div>
            </div>
            @if($software->screenshots && $software->screenshots->count() > 0)
            <div style="margin-top:12px;">
                <label style="color:var(--text-third);display:block;margin-bottom:8px;">截图 ({{ $software->screenshots->count() }})：</label>
                <div class="screenshot-gallery">
                    @foreach($software->screenshots as $screenshot)
                    <img src="{{ $screenshot->image_url }}" alt="截图" onclick="previewImage('{{ $screenshot->image_url }}')">
                    @endforeach
                </div>
            </div>
            @else
            <div style="margin-top:8px;">
                <label style="color:var(--text-third);">截图：</label>
                <span class="layui-badge layui-bg-gray">暂无截图</span>
            </div>
            @endif
        </div>
    </div>

    {{-- 版本列表 --}}
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-code-fork"></i> 版本信息</div>
        <div class="layui-card-body">
            <table class="layui-table" lay-skin="line">
                <thead>
                    <tr>
                        <th>版本号</th>
                        <th>文件大小</th>
                        <th>下载次数</th>
                        <th>是否当前版本</th>
                        <th>Changelog</th>
                        <th>创建时间</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($software->versions ?? [] as $version)
                    <tr>
                        <td><span class="layui-badge layui-bg-blue">{{ $version->version_no }}</span></td>
                        <td>{{ $version->file_size ? round($version->file_size / 1024 / 1024, 2) . ' MB' : '-' }}</td>
                        <td>{{ $version->download_count }}</td>
                        <td>
                            @if($version->is_current)
                            <span class="layui-badge layui-bg-green">是</span>
                            @else
                            <span class="layui-badge layui-bg-gray">否</span>
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($version->changelog, 60) ?: '-' }}</td>
                        <td>{{ $version->create_time?->format('Y-m-d H:i:s') ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="layui-text-center">暂无版本信息</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 历史审核信息（已处理时显示） --}}
    @if($software->audit_status != 0 && $software->audit_remark)
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-history"></i> 历史审核记录</div>
        <div class="layui-card-body">
            <div class="info-row">
                <div class="info-item">
                    <label>审核人ID：</label>
                    <span>{{ $software->audit_user_id ?: '-' }}</span>
                </div>
                <div class="info-item">
                    <label>审核时间：</label>
                    <span>{{ $software->audit_time?->format('Y-m-d H:i:s') ?? '-' }}</span>
                </div>
            </div>
            <div style="margin-top:12px;">
                <label style="color:var(--text-secondary);">审核意见：</label>
                <div class="description-block" style="margin-top:6px;">{{ $software->audit_remark }}</div>
            </div>
        </div>
    </div>
    @endif

    {{-- 审核操作区（仅待审核状态） --}}
    @if($software->audit_status == 0)
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-gavel"></i> 审核操作</div>
        <div class="layui-card-body">
            <form class="layui-form" lay-filter="auditForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">审核结果</label>
                    <div class="layui-input-block">
                        <input type="radio" name="audit_result" value="1" title="通过审核" checked>
                        <input type="radio" name="audit_result" value="2" title="驳回">
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">审核意见</label>
                    <div class="layui-input-block">
                        <textarea name="audit_remark" class="layui-textarea" rows="3" placeholder="请输入审核意见（必填）" lay-verify="required" lay-reqtext="请输入审核意见"></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <button type="button" class="layui-btn" lay-submit lay-filter="submitAudit" data-permission="niuren.boxcode.software.manage">
                            <i class="fa fa-check"></i> 确认提交
                        </button>
                        <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['form', 'layer'], function () {
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

    var softwareId = {{ $software->id }};
    var API_BASE = '/api/admin/niuren/boxcode/v1';

    // CSRF Token 配置
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        statusCode: {
            401: function () {
                layer.msg('登录已过期，请重新登录', { icon: 2, time: 1500 }, function () {
                    top.location.href = '/admin/login';
                });
            }
        }
    });

    // 关闭当前页面
    window.closeWin = function () {
        var index = parent.layer.getFrameIndex(window.name);
        if (index !== undefined) {
            parent.layer.close(index);
        } else {
            // 非弹窗模式，返回上一页
            history.back();
        }
    };

    // 图片预览
    window.previewImage = function (url) {
        layer.photos({
            photos: { data: [{ src: url }] },
            anim: 5
        });
    };

    // 权限校验
    function hasPermission(code) {
        if (typeof window.hasPermission === 'function') {
            return window.hasPermission(code);
        }
        if (typeof window.permissions === 'undefined' || !window.permissions) {
            return true;
        }
        if (window.permissions.indexOf('*') !== -1) {
            return true;
        }
        return window.permissions.indexOf(code) !== -1;
    }

    $('[data-permission]').each(function () {
        if (!hasPermission($(this).data('permission'))) {
            $(this).remove();
        }
    });

    // 提交审核
    form.on('submit(submitAudit)', function (data) {
        var auditResult = parseInt(data.field.audit_result);
        var auditRemark = $.trim(data.field.audit_remark);

        if (!auditRemark) {
            layer.msg('请输入审核意见', { icon: 2 });
            return false;
        }

        var $btn = $('button[lay-filter="submitAudit"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 提交中...');
        var layerIdx = layer.load(1);

        $.ajax({
            url: API_BASE + '/software/' + softwareId + '/audit',
            method: 'POST',
            data: {
                audit_result: auditResult,
                audit_remark: auditRemark
            },
            success: function (res) {
                layer.close(layerIdx);
                if (res.code === 0) {
                    layer.msg('审核提交成功', { icon: 1, time: 1500 }, function () {
                        // 刷新父级表格并关闭当前页
                        var index = parent.layer.getFrameIndex(window.name);
                        if (index !== undefined) {
                            try { parent.layui.table.reload('softwareTable'); } catch (e) {}
                            parent.layer.close(index);
                        } else {
                            history.back();
                        }
                    });
                } else {
                    layer.msg(res.msg || res.message || '审核失败', { icon: 2 });
                }
            },
            error: function (xhr) {
                layer.close(layerIdx);
                var msg = '请求失败';
                try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                layer.msg(msg, { icon: 2 });
            },
            complete: function () {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
        return false;
    });

    form.render();
});
</script>
</body>
</html>