<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>举报管理</title>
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
                        <input type="text" name="keyword" placeholder="软件名称" class="layui-input" autocomplete="off">
                    </div>
                </div>
                <div class="layui-col-md3">
                    <label class="layui-form-label">举报类型</label>
                    <div class="layui-input-block">
                        <select name="report_type">
                            <option value="">全部</option>
                            <option value="1">侵权</option>
                            <option value="4">违规内容</option>
                            <option value="2">恶意软件</option>
                            <option value="0">其他</option>
                        </select>
                    </div>
                </div>
                <div class="layui-col-md3">
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                        <select name="handle_status">
                            <option value="">全部</option>
                            <option value="0">待处理</option>
                            <option value="2">已处理</option>
                            <option value="3">已驳回</option>
                        </select>
                    </div>
                </div>
                <div class="layui-col-md3" style="text-align:right; padding-top:5px;">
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
        <table id="reportTable" lay-filter="reportTable"></table>
    </div>
</div>

<!-- 举报类型模板 -->
<script type="text/html" id="reportTypeTpl">
@verbatim
{{# var map = {1:'侵权',2:'恶意软件',3:'虚假信息',4:'违规内容'}; }}
{{# var clsMap = {1:'layui-bg-orange',2:'layui-bg-red',3:'layui-bg-black',4:'layui-bg-blue'}; }}
{{# var label = map[d.report_type] || '其他'; var cls = clsMap[d.report_type] || 'layui-bg-gray'; }}
<span class="layui-badge {{ cls }}">{{ label }}</span>
@endverbatim
</script>

<!-- 状态模板 -->
<script type="text/html" id="statusTpl">
@verbatim
{{# if(d.handle_status === 0){ }}
<span class="layui-badge layui-bg-orange">待处理</span>
{{# } else if(d.handle_status === 2){ }}
<span class="layui-badge layui-bg-green">已处理</span>
{{# } else if(d.handle_status === 3){ }}
<span class="layui-badge layui-bg-gray">已驳回</span>
{{# } else { }}
<span class="layui-badge">处理中</span>
{{# } }}
@endverbatim
</script>

<!-- 操作列模板 -->
<script type="text/html" id="actionTpl">
@verbatim
<a class="layui-btn layui-btn-xs" lay-event="view" data-permission="niuren.boxcode.report.manage">
    <i class="fa fa-eye"></i> 查看
</a>
{{# if(d.handle_status === 0){ }}
<a class="layui-btn layui-btn-xs layui-btn-normal" lay-event="handle" data-permission="niuren.boxcode.report.manage">
    <i class="fa fa-gavel"></i> 处理
</a>
{{# } }}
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

    // 字符串截断
    function truncate(str, len) {
        var s = String(str == null ? '' : str);
        return s.length > len ? s.substring(0, len) + '...' : s;
    }

    // 渲染表格
    var reportTable = table.render({
        elem: '#reportTable',
        url: API_BASE + '/report',
        method: 'get',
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
            { field: 'title', title: '被举报软件', minWidth: 180, templet: function (d) {
                var url = '/admin/niuren/boxcode/software/' + d.software_id + '/edit';
                return '<a href="' + escapeHtml(url) + '" target="_blank" style="color:var(--primary);">' + escapeHtml(d.title) + '</a>';
            } },
            { field: 'report_type', title: '举报类型', width: 100, templet: '#reportTypeTpl' },
            { field: 'user_id', title: '举报人ID', width: 100 },
            { field: 'title', title: '举报理由', minWidth: 200, templet: function (d) {
                return '<span title="' + escapeHtml(d.title) + '">' + escapeHtml(truncate(d.title, 30)) + '</span>';
            } },
            { field: 'handle_status', title: '状态', width: 90, templet: '#statusTpl' },
            { field: 'create_time', title: '举报时间', width: 170, sort: true },
            { title: '操作', width: 140, toolbar: '#actionTpl', fixed: 'right' }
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
        reportTable.reload({
            where: {
                keyword: $('input[name="keyword"]').val(),
                report_type: $('select[name="report_type"]').val(),
                handle_status: $('select[name="handle_status"]').val()
            },
            page: { curr: 1 }
        });
    });

    // 行操作事件
    table.on('tool(reportTable)', function (obj) {
        var rowData = obj.data;

        switch (obj.event) {
            case 'view':
                // 新窗口打开详情页
                layer.open({
                    type: 2,
                    title: '举报详情 #' + rowData.id,
                    area: ['750px', '600px'],
                    shade: [0.5, '#000'],
                    maxmin: true,
                    content: '/admin/niuren/boxcode/report/' + rowData.id
                });
                break;

            case 'handle':
                if (!hasPermission('niuren.boxcode.report.manage')) {
                    layer.msg('无操作权限', { icon: 2 });
                    return;
                }
                // 打开处理弹窗
                openHandleDialog(rowData.id);
                break;
        }
    });

    // 处理举报弹窗
    function openHandleDialog(reportId) {
        var html = '<div style="padding: 20px 25px;">'
            + '<form class="layui-form" lay-filter="handleForm" id="handleForm">'
            + '<div class="layui-form-item">'
            + '<label class="layui-form-label" style="white-space:nowrap;">处理结果</label>'
            + '<div class="layui-input-block">'
            + '<input type="radio" name="result_type" value="approve" title="通过举报" checked>'
            + '<div class="layui-form-mid layui-word-aux" style="margin-top:-5px;">对违规软件进行处罚</div>'
            + '<input type="radio" name="result_type" value="reject" title="驳回举报">'
            + '<div class="layui-form-mid layui-word-aux" style="margin-top:-5px;">举报不成立，驳回此举报</div>'
            + '</div>'
            + '</div>'
            + '<div class="layui-form-item" id="penaltyRow">'
            + '<label class="layui-form-label" style="white-space:nowrap;">处罚级别</label>'
            + '<div class="layui-input-block">'
            + '<select name="penalty_level">'
            + '<option value="1">轻微</option>'
            + '<option value="2">一般</option>'
            + '<option value="3">严重</option>'
            + '<option value="4">极严重</option>'
            + '</select>'
            + '</div>'
            + '</div>'
            + '<div class="layui-form-item">'
            + '<label class="layui-form-label" style="white-space:nowrap;">处理意见</label>'
            + '<div class="layui-input-block">'
            + '<textarea name="handle_remark" class="layui-textarea" rows="4" placeholder="请输入处理意见（必填）" lay-verify="required" lay-reqtext="请输入处理意见"></textarea>'
            + '</div>'
            + '</div>'
            + '<div class="layui-form-item" style="text-align:right;">'
            + '<button type="button" class="layui-btn" lay-submit lay-filter="submitHandle">确认处理</button>'
            + '<button type="reset" class="layui-btn layui-btn-primary">重置</button>'
            + '</div>'
            + '</form>'
            + '</div>';

        var dialogIndex = layer.open({
            type: 1,
            title: '处理举报 #' + reportId,
            area: ['550px', '420px'],
            content: html,
            success: function () {
                form.render();

                // 切换处理结果时联动处罚级别显隐
                form.on('radio', function (data) {
                    if (data.value === 'approve') {
                        $('#penaltyRow').show();
                    } else {
                        $('#penaltyRow').hide();
                    }
                });

                // 提交处理
                form.on('submit(submitHandle)', function (data) {
                    var resultType = data.field.result_type;
                    var payload = {
                        penalty_level: resultType === 'reject' ? '0' : data.field.penalty_level,
                        handle_remark: $.trim(data.field.handle_remark)
                    };

                    if (!payload.handle_remark) {
                        layer.msg('请输入处理意见', { icon: 2 });
                        return;
                    }

                    var $btn = $('button[lay-filter="submitHandle"]');
                    var originalHtml = $btn.html();
                    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 处理中...');
                    var loadIdx = layer.load(1);

                    $.ajax({
                        url: API_BASE + '/report/' + reportId + '/handle',
                        method: 'POST',
                        data: payload,
                        success: function (res) {
                            layer.close(loadIdx);
                            if (res.code === 0) {
                                layer.msg('处理成功', { icon: 1, time: 1500 }, function () {
                                    layer.close(dialogIndex);
                                    reportTable.reload();
                                });
                            } else {
                                layer.msg(res.msg || '处理失败', { icon: 2 });
                            }
                        },
                        error: function (xhr) {
                            layer.close(loadIdx);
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
            }
        });
    }
});
</script>
</body>
</html>