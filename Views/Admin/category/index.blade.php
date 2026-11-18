<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 分类管理</title>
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
                        <label class="layui-form-label">名称关键词</label>
                        <div class="layui-input-inline" style="width:200px;">
                            <input type="text" name="keyword" placeholder="分类名称" class="layui-input" autocomplete="off">
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">平台</label>
                        <div class="layui-input-inline" style="width:140px;">
                            <select name="platform">
                                <option value="">全部</option>
                                <option value="pc">PC</option>
                                <option value="mobile">移动</option>
                                <option value="web">Web</option>
                                <option value="other">其他</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <label class="layui-form-label">状态</label>
                        <div class="layui-input-inline" style="width:120px;">
                            <select name="status">
                                <option value="">全部</option>
                                <option value="1">启用</option>
                                <option value="0">禁用</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-inline">
                        <button type="button" class="layui-btn" id="searchBtn"><i class="layui-icon layui-icon-search"></i> 查询</button>
                        <button type="button" class="layui-btn layui-btn-primary" id="resetBtn">重置</button>
                        <button type="button" class="layui-btn layui-btn-normal" id="addBtn" data-permission="niuren.boxcode.category.manage"><i class="layui-icon layui-icon-add-1"></i> 新增</button>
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

    {{-- 平台模板 --}}
    <script type="text/html" id="platformTpl">
    @verbatim
        {{# if(d.platform === 'pc'){ }}
        <span class="layui-badge layui-bg-blue">PC</span>
        {{# } else if(d.platform === 'mobile'){ }}
        <span class="layui-badge layui-bg-cyan">移动</span>
        {{# } else if(d.platform === 'web'){ }}
        <span class="layui-badge layui-bg-green">Web</span>
        {{# } else { }}
        <span class="layui-badge layui-bg-gray">其他</span>
        {{# } }}
    @endverbatim
    </script>

    {{-- 状态模板 --}}
    <script type="text/html" id="statusTpl">
    @verbatim
        {{# if(d.status === 1){ }}
        <span class="layui-badge layui-bg-green">启用</span>
        {{# } else { }}
        <span class="layui-badge layui-bg-gray">禁用</span>
        {{# } }}
    @endverbatim
    </script>

    {{-- 名称模板（含层级缩进） --}}
    <script type="text/html" id="nameTpl">
    @verbatim
        {{# var prefix = ''; for(var i = 0; i < d._level; i++){ prefix += '&nbsp;&nbsp;&nbsp;&nbsp;'; } }}
        {{# if(d._level > 0){ prefix += '<i class="fa fa-caret-right" style="margin-right:4px;"></i>'; } }}
        {{ prefix }}{{ d.name }}
    @endverbatim
    </script>

    {{-- 操作模板 --}}
    <script type="text/html" id="actionTpl">
    @verbatim
        <a class="layui-btn layui-btn-xs" lay-event="edit" data-permission="niuren.boxcode.category.manage"><i class="fa fa-edit"></i> 编辑</a>
        <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="del" data-permission="niuren.boxcode.category.manage"><i class="fa fa-trash"></i> 删除</a>
    @endverbatim
    </script>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;
    var API = '/admin/niuren/boxcode/api/category';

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
        { field: 'name', title: '名称', minWidth: 200, templet: '#nameTpl' },
        { field: 'platform', title: '平台', width: 80, templet: '#platformTpl' },
        { field: 'slug', title: 'Slug', minWidth: 140 },
        { field: 'sort', title: '排序', width: 80 },
        { field: 'status', title: '状态', width: 80, templet: '#statusTpl' },
        { field: 'create_time', title: '创建时间', width: 160 },
        { title: '操作', width: 150, toolbar: '#actionTpl', fixed: 'right' }
    ]];

    table.render({
        elem: '#table',
        url: API,
        page: false,
        skin: false,
        cols: cols,
        parseData: function (res) {
            if (res.code !== 0) {
                return { code: 1, msg: res.msg || '', count: 0, data: [] };
            }
            var flatList = [];
            function flatten(items, level) {
                level = level || 0;
                if (!items || !items.length) return;
                items.forEach(function (item) {
                    flatList.push({
                        id: item.id,
                        name: item.name,
                        platform: item.platform,
                        slug: item.slug,
                        sort: item.sort,
                        status: item.status,
                        create_time: item.create_time,
                        _level: level
                    });
                    if (item.children && item.children.length) {
                        flatten(item.children, level + 1);
                    }
                });
            }
            if (res.data && res.data.length) {
                flatten(res.data);
            }
            return { code: 0, msg: '', count: flatList.length, data: flatList };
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
        form.val('search-form', { keyword: '', platform: '', status: '' });
        reloadTable();
    });

    $('#addBtn').on('click', function () {
        if (!window.hasPermission || !window.hasPermission('niuren.boxcode.category.manage')) {
            layer.msg('无操作权限', { icon: 2 }); return;
        }
        parent.layer.open({
            type: 2, title: '新增分类', area: ['550px', '450px'],
            content: '/admin/niuren/boxcode/category/create',
            end: function () { reloadTable(); }
        });
    });

    table.on('tool(table)', function (obj) {
        var d = obj.data;
        if (obj.event === 'edit') {
            parent.layer.open({
                type: 2, title: '编辑分类', area: ['550px', '450px'],
                content: '/admin/niuren/boxcode/category/' + d.id + '/edit',
                end: function () { reloadTable(); }
            });
        } else if (obj.event === 'del') {
            parent.layer.confirm('确定删除该分类吗？若存在子分类将无法删除。', { icon: 3, title: '删除确认' }, function (index) {
                parent.layer.close(index);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: API + '/' + d.id, type: 'DELETE', dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) { layer.msg('已删除', { icon: 1, time: 1000 }); reloadTable(); }
                        else { layer.msg(res.msg || '删除失败', { icon: 2 }); }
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