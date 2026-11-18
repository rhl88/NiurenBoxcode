<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>友链管理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
</head>
<body>
<!-- 搜索区 -->
<div class="layui-card">
    <div class="layui-card-body">
        <form class="layui-form" id="searchForm">
            <div class="layui-form-item layui-row layui-col-space15">
                <div class="layui-col-md3">
                    <label class="layui-form-label">关键词</label>
                    <div class="layui-input-block">
                        <input type="text" name="keyword" placeholder="站点名称" class="layui-input" autocomplete="off">
                    </div>
                </div>
                <div class="layui-col-md3">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                        <select name="status">
                            <option value="">全部</option>
                            <option value="1">启用</option>
                            <option value="0">禁用</option>
                        </select>
                    </div>
                </div>
                <div class="layui-col-md6" style="text-align:right; padding-top:5px;">
                    <button type="button" class="layui-btn" id="btnSearch"><i class="fa fa-search"></i> 查询</button>
                    <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 表格区 -->
<div class="layui-card">
    <div class="layui-card-body">
        <table id="linkTable" lay-filter="linkTable"></table>
    </div>
</div>

<!-- 工具栏模板 -->
<script type="text/html" id="toolbarTpl">
@verbatim
<div class="layui-btn-container">
    <button class="layui-btn" lay-event="add" data-permission="niuren.boxcode.friendlink.manage">
        <i class="fa fa-plus"></i> 新增友链
    </button>
</div>
@endverbatim
</script>

<!-- 状态模板 -->
<script type="text/html" id="statusTpl">
@verbatim
{{# if(d.status === 1){ }}
<span class="layui-badge layui-bg-green">启用</span>
{{# } else { }}
<span class="layui-badge layui-bg-gray">禁用</span>
{{# } }}
@endverbatim
</script>

<!-- 操作列模板 -->
<script type="text/html" id="actionTpl">
@verbatim
<a class="layui-btn layui-btn-xs" lay-event="edit" data-permission="niuren.boxcode.friendlink.manage">
    <i class="fa fa-edit"></i> 编辑
</a>
<a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="del" data-permission="niuren.boxcode.friendlink.manage">
    <i class="fa fa-trash-o"></i> 删除
</a>
@endverbatim
</script>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer'], function () {
    var table = layui.table;
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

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

    // 隐藏无权限按钮
    $('[data-permission]').each(function () {
        if (!hasPermission($(this).data('permission'))) {
            $(this).remove();
        }
    });

    // HTML 转义
    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    // 渲染表格
    var linkTable = table.render({
        elem: '#linkTable',
        url: API_BASE + '/friend-link',
        method: 'get',
        toolbar: '#toolbarTpl',
        defaultToolbar: ['filter', 'exports', 'print'],
        skin: false,
        even: true,
        page: {
            curr: 1,
            limit: 20,
            limits: [15, 20, 30, 50, 100],
            layout: ['count', 'prev', 'page', 'next', 'limit', 'skip'],
            groups: 5
        },
        parseData: function (res) {
            return {
                code: res.code,
                msg: res.msg,
                count: res.count,
                data: res.data
            };
        },
        request: {
            pageName: 'page',
            limitName: 'limit'
        },
        response: {
            statusCode: 0
        },
        cols: [[
            { field: 'id', title: 'ID', width: 80, sort: true },
            { field: 'name', title: '站点名称', width: 160 },
            { field: 'url', title: 'URL', minWidth: 220, templet: function (d) {
                return '<a href="' + escapeHtml(d.url) + '" target="_blank" style="color:var(--primary);">' + escapeHtml(d.url) + '</a>';
            } },
            { field: 'sort', title: '排序', width: 90, sort: true },
            { field: 'status', title: '状态', width: 90, templet: '#statusTpl' },
            { field: 'create_time', title: '创建时间', width: 170, sort: true },
            { title: '操作', width: 150, toolbar: '#actionTpl', fixed: 'right' }
        ]],
        done: function () {
            // 表格渲染完成后隐藏无权限操作按钮
            $('td [data-permission]').each(function () {
                if (!hasPermission($(this).data('permission'))) {
                    $(this).remove();
                }
            });
        }
    });

    // 搜索
    $('#btnSearch').on('click', function () {
        linkTable.reload({
            where: {
                keyword: $('input[name="keyword"]').val(),
                status: $('select[name="status"]').val()
            },
            page: { curr: 1 }
        });
    });

    // 工具栏事件
    table.on('toolbar(linkTable)', function (obj) {
        switch (obj.event) {
            case 'add':
                openFormDialog(0);
                break;
        }
    });

    // 行操作事件
    table.on('tool(linkTable)', function (obj) {
        var rowData = obj.data;

        switch (obj.event) {
            case 'edit':
                if (!hasPermission('niuren.boxcode.friendlink.manage')) {
                    layer.msg('无操作权限', { icon: 2 });
                    return;
                }
                openFormDialog(rowData.id);
                break;

            case 'del':
                if (!hasPermission('niuren.boxcode.friendlink.manage')) {
                    layer.msg('无操作权限', { icon: 2 });
                    return;
                }
                layer.confirm('确定删除友链【' + rowData.name + '】吗？', { icon: 3, title: '确认删除' }, function (index) {
                    var loadIdx = layer.load(1);
                    $.ajax({
                        url: API_BASE + '/friend-link/' + rowData.id,
                        method: 'DELETE',
                        success: function (res) {
                            layer.close(loadIdx);
                            if (res.code === 0) {
                                layer.msg('删除成功', { icon: 1, time: 1500 }, function () {
                                    linkTable.reload();
                                });
                            } else {
                                layer.msg(res.msg || '删除失败', { icon: 2 });
                            }
                        },
                        error: function (xhr) {
                            layer.close(loadIdx);
                            var msg = '请求失败';
                            try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                            layer.msg(msg, { icon: 2 });
                        }
                    });
                    layer.close(index);
                });
                break;
        }
    });

    // 打开新增/编辑弹窗（iframe 方式）
    function openFormDialog(id) {
        var title = id ? '编辑友链' : '新增友链';
        var contentUrl = id
            ? '/admin/niuren/boxcode/friend-link/' + id + '/edit'
            : '/admin/niuren/boxcode/friend-link/create';

        layer.open({
            type: 2,
            title: title,
            area: ['550px', '400px'],
            shade: [0.5, '#000'],
            maxmin: false,
            content: contentUrl,
            end: function () {
                // 关闭弹窗后刷新表格
                linkTable.reload();
            }
        });
    }
});
</script>
</body>
</html>