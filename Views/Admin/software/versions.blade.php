<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 版本管理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        html, body { height: 100%; margin: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .versions-container { height: 100%; display: flex; flex-direction: column; }
        .sw-info-bar { padding: 12px 15px; background: var(--bg-muted); border-bottom: 1px solid var(--border); flex-shrink: 0; }
        .sw-info-bar .sw-name { font-size: 16px; font-weight: 600; }
        .sw-info-bar .sw-meta { color: var(--text-third); font-size: 13px; margin-left: 15px; }
        .sw-table-wrap { flex: 1; overflow-y: auto; padding: 0; }
        .version-form-popup { padding: 15px; }
    </style>
    @include('admin.partials.permission-script')
</head>
<body>
<div class="versions-container">
    <div class="sw-info-bar">
        <span class="sw-name"><i class="fa fa-cube"></i> {{ $software['name'] ?? '未知软件' }}</span>
        <span class="sw-meta">当前版本：<strong>{{ $software->currentVersion->version_no ?? '--' }}</strong></span>
        <span class="sw-meta">累计下载：<strong>{{ $software->total_downloads ?? 0 }}</strong></span>
    </div>

    <div class="sw-table-wrap">
        <div class="layui-card" style="margin:0;border:none;box-shadow:none;">
            <div class="layui-card-body" style="padding:0;">
@verbatim
                <script type="text/html" id="toolbar">
                    <button class="layui-btn layui-btn-sm" lay-event="addVersion" data-permission="niuren.boxcode.software.manage">
                        <i class="fa fa-plus"></i> 新增版本
                    </button>
                </script>
                <script type="text/html" id="rowbar">
                    <a class="layui-btn layui-btn-xs" lay-event="editVersion" data-permission="niuren.boxcode.software.manage">
                        <i class="fa fa-edit"></i> 编辑
                    </a>
                    <a class="layui-btn layui-btn-xs" lay-event="setCurrent" data-permission="niuren.boxcode.software.manage">
                        <i class="fa fa-check-circle"></i> 设为当前
                    </a>
                    <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="deleteVersion" data-permission="niuren.boxcode.software.manage">
                        <i class="fa fa-trash"></i> 删除
                    </a>
                </script>
                <script type="text/html" id="versionStatusTpl">
                    {{# if(d.status == 1){ }}
                    <span class="layui-badge layui-bg-green">已发布</span>
                    {{# } else { }}
                    <span class="layui-badge layui-bg-gray">未发布</span>
                    {{# } }}
                </script>
                <script type="text/html" id="versionAuditTpl">
                    {{# if(d.audit_status == 0){ }}
                    <span class="layui-badge layui-bg-orange">待审核</span>
                    {{# } else if(d.audit_status == 1){ }}
                    <span class="layui-badge layui-bg-green">已通过</span>
                    {{# } else { }}
                    <span class="layui-badge layui-bg-red">已驳回</span>
                    {{# } }}
                </script>
                <script type="text/html" id="versionFlagTpl">
                    {{# if(d.is_current == 1){ }}
                    <span class="layui-badge layui-bg-blue">当前</span>
                    {{# } }}
                </script>
@endverbatim
                <table id="versionTable" lay-filter="versionTable"></table>
            </div>
        </div>
    </div>
</div>

@verbatim
<script type="text/html" id="versionFormTpl">
    <div class="version-form-popup">
        <form class="layui-form" lay-filter="versionForm">
            <input type="hidden" name="id" value="">
            <div class="layui-form-item">
                <label class="layui-form-label">版本号</label>
                <div class="layui-input-block">
                    <input type="text" name="version_no" lay-verify="required" placeholder="如 1.0.0" class="layui-input" autocomplete="off">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">文件路径</label>
                <div class="layui-input-block">
                    <input type="text" name="file_path" lay-verify="required" placeholder="文件路径" class="layui-input" autocomplete="off">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">文件名称</label>
                <div class="layui-input-block">
                    <input type="text" name="file_name" placeholder="文件名称" class="layui-input" autocomplete="off">
                </div>
            </div>
            <div class="layui-form-item">
                <label class="layui-form-label">更新日志</label>
                <div class="layui-input-block">
                    <textarea name="changelog" placeholder="## v1.0.0 (2026-01-01)&#10;&#10;### 新增&#10;- 功能描述&#10;&#10;### 修复&#10;- 修复说明&#10;&#10;### 变更&#10;- 变更说明" class="layui-textarea" style="min-height:120px;"></textarea>
                    <div class="layui-form-mid layui-word-aux" style="float:none;display:block;margin-left:0;">请遵循Changelog格式：以 ## 版本号 开头，使用 ### 新增/修复/变更 分类，条目以 - 开头</div>
                </div>
            </div>
            <div class="layui-form-item">
                <div class="layui-input-block">
                    <button type="submit" class="layui-btn layui-btn-sm layui-btn-normal" lay-submit lay-filter="saveVersion">
                        <i class="layui-icon layui-icon-ok"></i> 保存
                    </button>
                    <button type="button" class="layui-btn layui-btn-sm layui-btn-primary" id="btnCancelVersion">
                        <i class="fa fa-close"></i> 取消
                    </button>
                </div>
            </div>
        </form>
    </div>
</script>
@endverbatim

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        statusCode: {
            401: function () {
                parent.layer.msg('登录已过期，请重新登录', { icon: 2, time: 1500 }, function () {
                    top.location.href = '/admin/login';
                });
            }
        }
    });

    function hidePermButtons() {
        $('button[data-permission]').each(function () {
            if (!window.hasPermission || !window.hasPermission($(this).data('permission'))) {
                $(this).hide();
            }
        });
    }

    var softwareId = new URLSearchParams(window.location.search).get('id');
    var versionPopupIndex = null;

    var cols = [[
        { field: 'version_no', title: '版本号', width: 120 },
        { field: 'file_size', title: '文件大小', width: 100, templet: function (d) { return d.file_size || '--'; } },
        { field: 'download_count', title: '下载次数', width: 100, align: 'center', templet: function (d) { return d.download_count || 0; } },
        { field: 'status', title: '发布状态', width: 100, templet: '#versionStatusTpl', align: 'center' },
        { field: 'audit_status', title: '审核状态', width: 100, templet: '#versionAuditTpl', align: 'center' },
        { field: 'is_current', title: '标识', width: 90, templet: '#versionFlagTpl', align: 'center' },
        { field: 'create_time', title: '创建时间', width: 160 },
        { title: '操作', width: 140, toolbar: '#rowbar', fixed: 'right' }
    ]];

    table.render({
        elem: '#versionTable',
        url: '/api/admin/niuren/boxcode/v1/software/' + softwareId + '/versions',
        toolbar: '#toolbar',
        defaultToolbar: [],
        page: false,
        cols: cols,
        skin: false,
        parseData: function (res) {
            return {
                "code": res.code === 0 ? 0 : 1,
                "msg": res.msg || "",
                "count": (res.data || []).length,
                "data": res.data || []
            };
        },
        done: function () {
            hidePermButtons();
            $('td [data-permission]').each(function () {
                if (!window.hasPermission || !window.hasPermission($(this).data('permission'))) {
                    $(this).hide();
                }
            });
        }
    });

    function reloadVersionTable() {
        table.reload('versionTable');
    }

    function openVersionForm(title, data) {
        if (versionPopupIndex) {
            layer.close(versionPopupIndex);
            versionPopupIndex = null;
        }
        versionPopupIndex = layer.open({
            type: 1,
            title: title,
            area: ['500px', '400px'],
            content: $('#versionFormTpl').html(),
            success: function () {
                form.render(null, 'versionForm');
                if (data) {
                    form.val('versionForm', {
                        id: data.id || '',
                        version_no: data.version_no || '',
                        file_path: data.file_path || '',
                        file_name: data.file_name || '',
                        changelog: data.changelog || ''
                    });
                }
                $('#btnCancelVersion').off('click').on('click', function () {
                    layer.close(versionPopupIndex);
                    versionPopupIndex = null;
                });
            }
        });
    }

    // 工具栏
    table.on('toolbar(versionTable)', function (obj) {
        if (obj.event === 'addVersion') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                parent.layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            openVersionForm('新增版本');
        }
    });

    // 保存版本
    form.on('submit(saveVersion)', function (data) {
        var id = data.field.id;
        var url = id ? '/api/admin/niuren/boxcode/v1/software/' + softwareId + '/versions/' + id : '/api/admin/niuren/boxcode/v1/software/' + softwareId + '/versions';
        var method = id ? 'PUT' : 'POST';

        var $btn = $('button[lay-filter="saveVersion"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 保存中...');
        var loadIdx = layer.load(1);

        $.ajax({
            url: url,
            type: method,
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(data.field),
            success: function (res) {
                layer.close(loadIdx);
                if (res.code === 0) {
                    layer.close(versionPopupIndex);
                    versionPopupIndex = null;
                    parent.layer.msg(id ? '编辑成功' : '新增成功', { icon: 1, time: 1000 });
                    reloadVersionTable();
                } else {
                    parent.layer.msg(res.message || '操作失败', { icon: 2, time: 1500 });
                }
            },
            error: function (xhr) {
                layer.close(loadIdx);
                var msg = '请求失败';
                try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                parent.layer.msg(msg, { icon: 2, time: 1500 });
            },
            complete: function () {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
        return false;
    });

    // 行内操作
    table.on('tool(versionTable)', function (obj) {
        var data = obj.data;
        if (obj.event === 'editVersion') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                parent.layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            openVersionForm('编辑版本', data);
        } else if (obj.event === 'deleteVersion') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                parent.layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            parent.layer.confirm('确认删除版本 v' + data.version_no + '？', { icon: 3 }, function (idx) {
                parent.layer.close(idx);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: '/api/admin/niuren/boxcode/v1/software/' + softwareId + '/versions/' + data.id,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            parent.layer.msg('删除成功', { icon: 1, time: 1000 });
                            reloadVersionTable();
                        } else {
                            parent.layer.msg(res.message || '删除失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        parent.layer.msg(msg, { icon: 2, time: 1500 });
                    }
                });
            });
        } else if (obj.event === 'setCurrent') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                parent.layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            if (data.is_current == 1) {
                parent.layer.msg('已是当前版本', { icon: 0, time: 1000 });
                return;
            }
            parent.layer.confirm('确认将 v' + data.version_no + ' 设为当前版本？', { icon: 3 }, function (idx) {
                parent.layer.close(idx);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: '/api/admin/niuren/boxcode/v1/software/' + softwareId + '/versions/' + data.id + '/set-current',
                    type: 'POST',
                    dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            parent.layer.msg('已设为当前版本', { icon: 1, time: 1000 });
                            reloadVersionTable();
                        } else {
                            parent.layer.msg(res.message || '操作失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        parent.layer.msg(msg, { icon: 2, time: 1500 });
                    }
                });
            });
        }
    });
});
</script>
</body>
</html>