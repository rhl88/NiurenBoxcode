<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 入驻申请管理</title>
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
                        <label class="layui-form-label">审核状态</label>
                        <div class="layui-input-inline" style="width:140px;">
                            <select name="review_status">
                                <option value="">全部</option>
                                <option value="0">待处理</option>
                                <option value="1">已通过</option>
                                <option value="2">已驳回</option>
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

    {{-- 审核状态模板 --}}
    <script type="text/html" id="reviewStatusTpl">
    @verbatim
        {{# if(d.review_status === 0){ }}
        <span class="layui-badge layui-bg-orange">待处理</span>
        {{# } else if(d.review_status === 1){ }}
        <span class="layui-badge layui-bg-green">已通过</span>
        {{# } else if(d.review_status === 2){ }}
        <span class="layui-badge layui-bg-gray">已驳回</span>
        {{# } else { }}
        <span class="layui-badge">-</span>
        {{# } }}
    @endverbatim
    </script>

    {{-- 操作模板 --}}
    <script type="text/html" id="actionTpl">
    @verbatim
        {{# if(d.review_status === 0){ }}
        <a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="approve" data-permission="niuren.boxcode.developer.approve"><i class="fa fa-check"></i> 通过</a>
        <a class="layui-btn layui-btn-xs layui-btn-danger" lay-event="reject" data-permission="niuren.boxcode.developer.approve"><i class="fa fa-times"></i> 驳回</a>
        {{# } else { }}
        <a class="layui-btn layui-btn-xs" lay-event="view"><i class="fa fa-eye"></i> 查看详情</a>
        {{# } }}
    @endverbatim
    </script>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['table', 'form', 'layer', 'jquery'], function () {
    var table = layui.table, form = layui.form, layer = layui.layer, $ = layui.jquery;
    var API = '/admin/niuren/boxcode/api/developer-applications';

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
        { field: 'name', title: '申请人/企业名称', minWidth: 160 },
        { field: 'type', title: '类型', width: 80, templet: '#typeTpl' },
        { field: 'identifier', title: '标识', minWidth: 120 },
        { field: 'review_status', title: '审核状态', width: 90, templet: '#reviewStatusTpl' },
        { field: 'create_time', title: '申请时间', width: 160 },
        { title: '操作', width: 170, toolbar: '#actionTpl', fixed: 'right' }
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
        form.val('search-form', { keyword: '', type: '', review_status: '' });
        reloadTable();
    });

    // 行工具事件
    table.on('tool(table)', function (obj) {
        var d = obj.data;
        if (obj.event === 'approve') {
            parent.layer.confirm('确定通过该入驻申请吗？通过后将自动创建开发者账号。', { icon: 3, title: '通过确认' }, function (index) {
                parent.layer.close(index);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: API + '/' + d.id + '/approve', type: 'POST', dataType: 'json',
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) { layer.msg(res.msg || '已通过', { icon: 1, time: 1000 }); reloadTable(); }
                        else { layer.msg(res.msg || '操作失败', { icon: 2 }); }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2 });
                    }
                });
            });
        } else if (obj.event === 'reject') {
            parent.layer.prompt({ title: '驳回原因', formType: 2, area: ['400px', '200px'] }, function (value, index, elem) {
                parent.layer.close(index);
                var loadIdx = layer.load(1);
                $.ajax({
                    url: API + '/' + d.id + '/reject', type: 'POST', dataType: 'json',
                    data: { review_remark: value },
                    success: function (res) {
                        layer.close(loadIdx);
                        if (res.code === 0) { layer.msg(res.msg || '已驳回', { icon: 1, time: 1000 }); reloadTable(); }
                        else { layer.msg(res.msg || '操作失败', { icon: 2 }); }
                    },
                    error: function (xhr) {
                        layer.close(loadIdx);
                        var msg = '请求失败';
                        try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                        layer.msg(msg, { icon: 2 });
                    }
                });
            });
        } else if (obj.event === 'view') {
            var loadIdx = layer.load(1);
            $.ajax({
                url: API + '/' + d.id, type: 'GET', dataType: 'json',
                success: function (res) {
                    layer.close(loadIdx);
                    if (res.code !== 0) { layer.msg(res.msg || '获取失败', { icon: 2 }); return; }
                    var app = res.data;
                    var typeLabel = app.type === 1 ? '个人' : (app.type === 2 ? '企业' : '-');
                    var typeFields = '';
                    if (app.type === 1) {
                        typeFields = '<tr><td width="100">真实姓名</td><td>' + (app.real_name || '-') + '</td></tr>'
                            + '<tr><td>身份证号</td><td>' + (app.id_card || '-') + '</td></tr>';
                    } else if (app.type === 2) {
                        typeFields = '<tr><td>企业名称</td><td>' + (app.enterprise_name || '-') + '</td></tr>'
                            + '<tr><td>营业执照号</td><td>' + (app.enterprise_license || '-') + '</td></tr>';
                    }
                    var statusLabel = {0:'待处理',1:'已通过',2:'已驳回'}[app.review_status] || '-';
                    var detailHtml = '<div style="padding:10px 20px;max-height:400px;overflow-y:auto;">'
                        + '<table class="layui-table" style="margin:0;">'
                        + '<colgroup><col width="100"><col></colgroup>'
                        + '<tr><td>申请ID</td><td>' + app.id + '</td></tr>'
                        + '<tr><td>开发者名称</td><td>' + (app.name || '-') + '</td></tr>'
                        + '<tr><td>标识</td><td>' + (app.identifier || '-') + '</td></tr>'
                        + '<tr><td>类型</td><td>' + typeLabel + '</td></tr>'
                        + typeFields
                        + '<tr><td>个性签名</td><td>' + (app.slogan || '-') + '</td></tr>'
                        + '<tr><td>简介</td><td>' + (app.introduction || '-') + '</td></tr>'
                        + '<tr><td>网站</td><td>' + (app.website || '-') + '</td></tr>'
                        + '<tr><td>邮箱</td><td>' + (app.email || '-') + '</td></tr>'
                        + '<tr><td>微信</td><td>' + (app.wechat || '-') + '</td></tr>'
                        + '<tr><td>GitHub</td><td>' + (app.github || '-') + '</td></tr>'
                        + '<tr><td>审核状态</td><td>' + statusLabel + '</td></tr>'
                        + (app.review_remark ? '<tr><td>驳回原因</td><td>' + app.review_remark + '</td></tr>' : '')
                        + '<tr><td>申请时间</td><td>' + (app.create_time || '-') + '</td></tr>'
                        + (app.review_time ? '<tr><td>审核时间</td><td>' + app.review_time + '</td></tr>' : '')
                        + '</table></div>';
                    parent.layer.open({
                        type: 1, title: '申请详情', area: ['650px', '480px'],
                        content: detailHtml
                    });
                },
                error: function () {
                    layer.close(loadIdx);
                    layer.msg('获取详情失败', { icon: 2 });
                }
            });
        }
    });
});
</script>
</body>
</html>