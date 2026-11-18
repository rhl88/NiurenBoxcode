<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 仪表盘</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        .stat-card { text-align: center; padding: 24px 12px; background: var(--bg); border-radius: 8px; border: 1px solid var(--border); }
        .stat-card .stat-icon { font-size: 36px; margin-bottom: 10px; }
        .stat-card .stat-number { font-size: 32px; font-weight: 700; line-height: 1.2; }
        .stat-card .stat-label { font-size: 13px; color: var(--text-third); margin-top: 6px; }
        .stat-card.blue .stat-icon { color: var(--primary); }
        .stat-card.orange .stat-icon { color: var(--warning); }
        .stat-card.green .stat-icon { color: var(--success); }
        .stat-card.purple .stat-icon { color: var(--global-primary-color); }
        .stat-card.blue .stat-number { color: var(--primary); }
        .stat-card.orange .stat-number { color: var(--warning); }
        .stat-card.green .stat-number { color: var(--success); }
        .stat-card.purple .stat-number { color: var(--global-primary-color); }
    </style>
    @include('admin.partials.permission-script')
</head>
<body>
<div class="pear-container">
    <div class="layui-card">
        <div class="layui-card-header">
            <i class="fa fa-dashboard"></i> 数据概览
            <span style="float:right;">
                <button class="layui-btn layui-btn-sm layui-btn-normal" id="btnRefresh">
                    <i class="fa fa-refresh"></i> 刷新数据
                </button>
            </span>
        </div>
        <div class="layui-card-body">
            <div class="layui-row layui-col-space15" id="statCards">
                <div class="layui-col-md3">
                    <div class="stat-card blue">
                        <div class="stat-icon"><i class="fa fa-cubes"></i></div>
                        <div class="stat-number" id="statTotal">{{ $stats['total'] ?? 0 }}</div>
                        <div class="stat-label">软件总数</div>
                    </div>
                </div>
                <div class="layui-col-md3">
                    <div class="stat-card orange">
                        <div class="stat-icon"><i class="fa fa-clock-o"></i></div>
                        <div class="stat-number" id="statPending">{{ $stats['pending'] ?? 0 }}</div>
                        <div class="stat-label">待审核数</div>
                    </div>
                </div>
                <div class="layui-col-md3">
                    <div class="stat-card green">
                        <div class="stat-icon"><i class="fa fa-user-circle"></i></div>
                        <div class="stat-number" id="statDevelopers">{{ $stats['developers'] ?? 0 }}</div>
                        <div class="stat-label">开发者总数</div>
                    </div>
                </div>
                <div class="layui-col-md3">
                    <div class="stat-card purple">
                        <div class="stat-icon"><i class="fa fa-download"></i></div>
                        <div class="stat-number" id="statTodayDownload">{{ $stats['today_download'] ?? '--' }}</div>
                        <div class="stat-label">今日下载量</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['jquery', 'layer'], function () {
    var $ = layui.jquery, layer = layui.layer;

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

    $('#btnRefresh').on('click', function () {
        var $btn = $(this);
        $btn.prop('disabled', true).find('i').addClass('fa-spin');
        $.ajax({
            url: '/api/admin/niuren/boxcode/v1/dashboard/overview',
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.code === 0 && res.data) {
                    $('#statTotal').text(res.data.total || 0);
                    $('#statPending').text(res.data.pending || 0);
                    $('#statDevelopers').text(res.data.developers || 0);
                    $('#statTodayDownload').text(res.data.today_download || 0);
                    layer.msg('数据已刷新', { icon: 1, time: 1000 });
                } else {
                    layer.msg(res.message || '获取数据失败', { icon: 2, time: 1500 });
                }
            },
            error: function (xhr) {
                var msg = '请求失败';
                try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                layer.msg(msg, { icon: 2, time: 1500 });
            },
            complete: function () {
                $btn.prop('disabled', false).find('i').removeClass('fa-spin');
            }
        });
    });
});
</script>
</body>
</html>