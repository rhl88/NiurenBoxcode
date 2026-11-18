<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 开发者管理</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
</head>
<body>
<div class="pear-container">

    {{-- 搜索条件卡 --}}
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form" lay-filter="search-form" style="margin-top:0;">
                <div class="layui-form-item">
                    <div class="layui-inline">
                        <label class="layui-form-label">关键词</label>
                        <div class="layui-input-inline" style="width:220px;">
                            <input type="text" name="keyword" placeholder="名称/标识" class="layui-input" autocomplete="off">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">类型</label>
                        <div class="layui-input-inline" style="width:120px;">
                            <select name="type">
                                <option value="">全部</option>
                                <option value="1">个人</option>
                                <option value="2">企业</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">状态</label>
                        <div class="layui-input-inline" style="width:120px;">
                            <select name="status">
                                <option value="">全部</option>
                                <option value="1">正常</option>
                                <option value="0">禁用</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i> 查询</button>
                        <button type="button" class="layui-btn layui-btn-primary" id="resetBtn">重置</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 表格卡 --}}
    <div class="layui-card">
        <div class="layui-card-body">
            <table id="table" lay-filter="table"></table>
        </div>
    </div>

    {{-- 类型模板 --}}
    <script type="text/html" id="typeTpl">
    @verbatim
        {{# if(d.type === 1){ }}
        <span>个人</span>
        {{# } else if(d.type === 2){ }}
        <span>企业</span>
        {{# } else { }}
        <span>-</span>
        {{# } }}
    @endverbatim
    </script>

    {{-- 状态模板 --}}
    <script type="text/html" id="statusTpl">
    @verbatim
        {{# if(d.status === 1){ }}
        <span class="layui-badge layui-bg-green">正常</span>
        {{# } else { }}
        <span class="layui-badge layui-bg-gray">禁用</span>
        {{# } }}
    @endverbatim
    </script>

    {{-- 操作模板 --}}
    <script type="text/html" id="actionTpl">
    @verbatim
        <a class="layui-btn layui-btn-xs" lay-event="view" data-permission="niuren.boxcode.developer.view"><i class="fa fa-eye"></i> 详情</a>
        {{# if(d.status === 1){ }}
        <a class="layui-btn layui-btn-xs layui-btn-warm" lay-event="disable" data-permission="niuren.boxcode.developer.manage"><i class="fa fa-ban"></i> 禁用</a>
        {{# } else { }}
        <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="enable" data-permission="niuren.boxcode.developer.manage"><i class="fa fa-check"></i> 启用</a>
        {{# } }}
    @endverbatim
    </script>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;
    var API = '/admin/niuren/boxcode/api/developer';

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        statusCode: {
            401: function () { layer.msg('登录已过期', { icon: 2 }, function () { top.location.href = '/admin/login'; }); }
        }
    });

    var hidePermButtons = function () {
        $('button[data-permission]').each(function () {
            if (!window.hasPermission || !window.hasPermission($(this).data('permission'))) { $(this).hide(); }
        });
    };
    hidePermButtons();

    var cols = [[
        { field: 'id', title: 'ID', width: 70, fixed: 'left' },
        { field: 'name', title: '名称', minWidth: 160 },
        { field: 'identifier', title: '标识', minWidth: 140 },
        { field: 'type', title: '类型', width: 80, templet: '#typeTpl' },
        { field: 'software_count', title: '软件数量', width: 100 },
        { field: 'status', title: '状态', width: 80, templet: '#statusTpl' },
        { field: 'create_time', title: '创建时间', width: 160 },
        { title: '操作', width: 150, toolbar: '#actionTpl', fixed: 'right' }
    ]];

    table.render({
        elem: '#table',
        url: API,
        page: { layout: ['count', 'prev', 'page', 'next', 'limit'], groups: 5, limit: 15, limits: [15, 30, 50, 100] },
        skin: false,
        cols: cols,
        parseData: function (res) {
            return { code: res.code === 0 ? 0 : 1, msg: res.msg || '', count: res.count || 0, data: res.data || [] };
        },
        done: function () {
            $('td [data-permission]').each(function () {
                if (!window.hasPermission || !window.hasPermission($(this).data('permission'))) { $(this).hide(); }
            });
        }
    });

    function reloadTable() { table.reload('table', { where: form.val('search-form') }); }

    $('#searchBtn').on('click', reloadTable);
    $('#resetBtn').on('click', function () {
        form.val('search-form', { keyword: '', type: '', status: '' });
        reloadTable();
    });

    // 行工具事件
    table.on('tool(table)', function (obj) {
        var d = obj.data;
        if (obj.event === 'view') {
            parent.layer.open({
                type: 2, title: '开发者详情 - ' + d.name, area: ['800px', '600px'],
                content: '/admin/niuren/boxcode/developer/' + d.id,
                end: function () { reloadTable(); }
            });
        } else if (obj.event === 'disable' || obj.event === 'enable') {
            var actionText = obj.event === 'disable' ? '禁用' : '启用';
            parent.layer.confirm('确定' + actionText + '该开发者吗？', { icon: 3, title: actionText + '确认' }, function (index) {
                parent.layer.close(index);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: API + '/' + d.id + '/toggle-status', type: 'PUT', dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) {
                            layer.msg(res.msg || '状态已更新', { icon: 1, time: 1000 });
                            reloadTable();
                        } else { layer.msg(res.msg || '操作失败', { icon: 2 }); }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2 });
                    }
                });
            });
        }
    });
});
</script>
</body>
</html>