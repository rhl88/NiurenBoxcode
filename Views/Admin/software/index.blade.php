<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 软件管理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
</head>
<body>
<div class="pear-container">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form" id="searchForm">
                <div class="layui-row layui-col-space10">
                    <div class="layui-col-md2">
                        <input type="text" name="keyword" placeholder="关键词搜索" class="layui-input" autocomplete="off">
                    </div>
                    <div class="layui-col-md2">
                        <select name="category_id" lay-search>
                            <option value="">全部分类</option>
                            @if(!empty($categories))
                            @foreach($categories as $cat)
                            <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="layui-col-md2">
                        <select name="platform">
                            <option value="">全部平台</option>
                            <option value="pc">PC</option>
                            <option value="mobile">移动</option>
                            <option value="web">Web</option>
                            <option value="other">其他</option>
                        </select>
                    </div>
                    <div class="layui-col-md2">
                        <select name="status">
                            <option value="">全部状态</option>
                            <option value="1">已发布</option>
                            <option value="0">已下架</option>
                        </select>
                    </div>
                    <div class="layui-col-md2">
                        <select name="audit_status">
                            <option value="">全部审核</option>
                            <option value="0">待审核</option>
                            <option value="1">已通过</option>
                            <option value="2">已驳回</option>
                        </select>
                    </div>
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-sm layui-btn-normal" id="btnSearch">
                            <i class="fa fa-search"></i> 查询
                        </button>
                        <button type="reset" class="layui-btn layui-btn-sm layui-btn-primary" id="btnReset">
                            <i class="fa fa-refresh"></i> 重置
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="layui-card">
        <div class="layui-card-body">
@verbatim
            <script type="text/html" id="toolbar">
                <button class="layui-btn layui-btn-sm" lay-event="add" data-permission="niuren.boxcode.software.manage">
                    <i class="fa fa-plus"></i> 新增
                </button>
                <button class="layui-btn layui-btn-sm layui-btn-danger" lay-event="batchDelete" data-permission="niuren.boxcode.software.manage">
                    <i class="fa fa-trash"></i> 批量删除
                </button>
            </script>
            <script type="text/html" id="rowbar">
                <a class="layui-btn layui-btn-xs" lay-event="edit" data-permission="niuren.boxcode.software.manage">
                    <i class="fa fa-edit"></i> 编辑
                </a>
                <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="versions" data-permission="niuren.boxcode.software.manage">
                    <i class="fa fa-list"></i> 版本
                </a>
                {{# if(d.audit_status != 1){ }}
                <a class="layui-btn layui-btn-xs layui-btn-warm" lay-event="audit" data-permission="niuren.boxcode.software.audit">
                    <i class="fa fa-check-circle"></i> 审核
                </a>
                {{# } }}
                <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="delete" data-permission="niuren.boxcode.software.manage">
                    <i class="fa fa-trash"></i> 删除
                </a>
            </script>
            <script type="text/html" id="platformTpl">
                {{# if(d.platform === 'pc'){ }}
                <span class="layui-badge layui-bg-blue">PC</span>
                {{# } else if(d.platform === 'mobile'){ }}
                <span class="layui-badge layui-bg-orange">移动</span>
                {{# } else if(d.platform === 'web'){ }}
                <span class="layui-badge layui-bg-green">Web</span>
                {{# } else { }}
                <span class="layui-badge layui-bg-gray">其他</span>
                {{# } }}
            </script>
            <script type="text/html" id="statusTpl">
                {{# if(d.status == 1){ }}
                <span class="layui-badge layui-bg-green">已发布</span>
                {{# } else { }}
                <span class="layui-badge layui-bg-gray">已下架</span>
                {{# } }}
            </script>
            <script type="text/html" id="auditTpl">
                {{# if(d.audit_status == 0){ }}
                <span class="layui-badge layui-bg-orange">待审核</span>
                {{# } else if(d.audit_status == 1){ }}
                <span class="layui-badge layui-bg-green">已通过</span>
                {{# } else { }}
                <span class="layui-badge layui-bg-red">已驳回</span>
                {{# } }}
            </script>
@endverbatim
            <table id="softwareTable" lay-filter="softwareTable"></table>
        </div>
    </div>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;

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

    form.render();

    function hidePermButtons() {
        $('button[data-permission]').each(function () {
            if (!window.hasPermission || !window.hasPermission($(this).data('permission'))) {
                $(this).hide();
            }
        });
    }

    var cols = [[
        { type: 'checkbox', fixed: 'left' },
        { field: 'id', title: 'ID', width: 70, align: 'center' },
        { field: 'name', title: '名称', minWidth: 150 },
        { field: 'category_name', title: '分类', width: 100 },
        { field: 'platform', title: '平台', width: 80, templet: '#platformTpl', align: 'center' },
        { field: 'current_version', title: '版本号', width: 100, align: 'center', templet: function (d) { return d.current_version || '--'; } },
        { field: 'developer_name', title: '开发者', width: 100, templet: function (d) { return d.developer_name || '--'; } },
        { field: 'status', title: '状态', width: 90, templet: '#statusTpl', align: 'center' },
        { field: 'audit_status', title: '审核', width: 90, templet: '#auditTpl', align: 'center' },
        { field: 'update_time', title: '更新时间', width: 160, templet: function (d) { return d.update_time || '--'; } },
        { title: '操作', width: 230, toolbar: '#rowbar', fixed: 'right' }
    ]];

    table.render({
        elem: '#softwareTable',
        url: '/api/admin/niuren/boxcode/v1/software',
        toolbar: '#toolbar',
        defaultToolbar: ['filter', 'exports', 'print'],
        page: {
            layout: ['count', 'prev', 'page', 'next', 'limit'],
            groups: 5,
            limit: 15,
            limits: [15, 30, 50, 100]
        },
        cols: cols,
        skin: false,
        parseData: function (res) {
            return {
                "code": res.code === 0 ? 0 : 1,
                "msg": res.msg || "",
                "count": res.count || 0,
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

    table.on('toolbar(softwareTable)', function (obj) {
        if (obj.event === 'add') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            layer.open({
                type: 2,
                title: '新增软件',
                area: ['800px', '600px'],
                content: '/admin/niuren/boxcode/software/create',
                end: function () { reloadTable(); }
            });
        } else if (obj.event === 'batchDelete') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            var checked = table.checkStatus('softwareTable').data;
            if (checked.length === 0) {
                layer.msg('请至少选择一项', { icon: 0, time: 1500 });
                return;
            }
            layer.confirm('确认删除选中的 ' + checked.length + ' 项？', { icon: 3 }, function (idx) {
                layer.close(idx);
                var ids = checked.map(function (item) { return item.id; });
                var loadIdx = layer.load(1);
                $.ajax({
                    url: '/api/admin/niuren/boxcode/v1/software/batch-delete',
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    data: JSON.stringify({ ids: ids }),
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            layer.msg('删除成功', { icon: 1, time: 1000 });
                            reloadTable();
                        } else {
                            layer.msg(res.message || '删除失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2, time: 1500 });
                    }
                });
            });
        }
    });

    table.on('tool(softwareTable)', function (obj) {
        var data = obj.data;
        if (obj.event === 'edit') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            layer.open({
                type: 2,
                title: '编辑软件',
                area: ['800px', '600px'],
                content: '/admin/niuren/boxcode/software/edit?id=' + data.id,
                end: function () { reloadTable(); }
            });
        } else if (obj.event === 'versions') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            layer.open({
                type: 2,
                title: '版本管理 - ' + data.name,
                area: ['900px', '550px'],
                content: '/admin/niuren/boxcode/software/versions?id=' + data.id,
                end: function () { reloadTable(); }
            });
        } else if (obj.event === 'audit') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.audit')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            layer.prompt({ title: '审核意见（可选）', area: ['400px'] }, function (remark, idx) {
                layer.close(idx);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: '/api/admin/niuren/boxcode/v1/software/' + data.id + '/audit',
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    data: JSON.stringify({ audit_result: 1, audit_remark: remark || '' }),
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            layer.msg('审核通过', { icon: 1, time: 1000 });
                            reloadTable();
                        } else {
                            layer.msg(res.message || '审核失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2, time: 1500 });
                    }
                });
            });
        } else if (obj.event === 'delete') {
            if (!window.hasPermission || !window.hasPermission('niuren.boxcode.software.manage')) {
                layer.msg('无操作权限', { icon: 2, time: 1000 });
                return;
            }
            layer.confirm('确认删除 "' + data.name + '"？', { icon: 3 }, function (idx) {
                layer.close(idx);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: '/api/admin/niuren/boxcode/v1/software/' + data.id,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            layer.msg('删除成功', { icon: 1, time: 1000 });
                            reloadTable();
                        } else {
                            layer.msg(res.message || '删除失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2, time: 1500 });
                    }
                });
            });
        }
    });

    $('#btnSearch').on('click', function () {
        reloadTable();
    });

    $('#btnReset').on('click', function () {
        $('#searchForm')[0].reset();
        form.render();
        reloadTable();
    });

    function reloadTable() {
        var params = {};
        $('#searchForm').find('input,select').each(function () {
            var name = $(this).attr('name');
            var val = $(this).val();
            if (name && val !== '' && val !== null) {
                params[name] = val;
            }
        });
        table.reload('softwareTable', { where: params, page: { curr: 1 } });
    }
});
</script>
</body>
</html>