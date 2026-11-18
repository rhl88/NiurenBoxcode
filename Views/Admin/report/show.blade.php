<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>举报详情</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .detail-wrap { padding: 20px; height: 100vh; overflow-y: auto; }
        .layui-card-header { font-weight: bold; }
        .info-row { display: flex; flex-wrap: wrap; gap: 4px 24px; }
        .info-item { min-width: 180px; margin-bottom: 8px; }
        .info-item label { color: var(--text-third); display: inline-block; min-width: 70px; }
        .info-item span { color: var(--text-primary); }
        .description-block { background: var(--bg-muted); border: 1px solid var(--border); border-radius: 4px; padding: 15px; line-height: 1.8; white-space: pre-wrap; word-break: break-all; color: var(--text-primary); max-height: 300px; overflow-y: auto; }
        .layui-form-label { white-space: nowrap; }
    </style>
</head>
<body>
<div class="detail-wrap">
    <!-- 举报信息卡 -->
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-exclamation-triangle"></i> 举报信息</div>
        <div class="layui-card-body">
            <div class="info-row">
                <div class="info-item">
                    <label>被举报软件：</label>
                    <span>
                        @if($report->software)
                        <a href="/admin/niuren/boxcode/software/{{ $report->software_id }}/edit" target="_blank" style="color:var(--primary);">
                            {{ $report->software->name }}
                        </a>
                        @else
                        未知软件（ID: {{ $report->software_id }}）
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <label>举报类型：</label>
                    <span>
                        @php
                        $typeMap = [1 => '侵权', 2 => '恶意软件', 3 => '虚假信息', 4 => '违规内容'];
                        $typeCls = [1 => 'layui-bg-orange', 2 => 'layui-bg-red', 3 => 'layui-bg-black', 4 => 'layui-bg-blue'];
                        $typeLabel = $typeMap[$report->report_type] ?? '其他';
                        $typeBadge = $typeCls[$report->report_type] ?? 'layui-bg-gray';
                        @endphp
                        <span class="layui-badge {{ $typeBadge }}">{{ $typeLabel }}</span>
                    </span>
                </div>
                <div class="info-item">
                    <label>举报人ID：</label>
                    <span>{{ $report->user_id }}</span>
                </div>
                <div class="info-item">
                    <label>举报时间：</label>
                    <span>{{ $report->create_time?->format('Y-m-d H:i:s') ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <label>IP地址：</label>
                    <span>{{ $report->ip ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <label>当前状态：</label>
                    <span>
                        @php
                        $statusMap = [0 => ['label' => '待处理', 'cls' => 'layui-bg-orange'], 1 => ['label' => '处理中', 'cls' => ''], 2 => ['label' => '已处理', 'cls' => 'layui-bg-green'], 3 => ['label' => '已驳回', 'cls' => 'layui-bg-gray']];
                        $status = $statusMap[$report->handle_status] ?? ['label' => '未知', 'cls' => 'layui-bg-gray'];
                        @endphp
                        <span class="layui-badge {{ $status['cls'] }}">{{ $status['label'] }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 举报理由 -->
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-align-left"></i> 举报理由</div>
        <div class="layui-card-body">
            <div class="description-block">{{ $report->description ?: '未提供举报理由' }}</div>
        </div>
    </div>

    @if($report->handle_status == 2 || $report->handle_status == 3)
    <!-- 处理信息卡（仅已处理/已驳回时显示） -->
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-gavel"></i> 处理信息</div>
        <div class="layui-card-body">
            <div class="info-row">
                <div class="info-item">
                    <label>处理人ID：</label>
                    <span>{{ $report->handle_user_id ?: '-' }}</span>
                </div>
                <div class="info-item">
                    <label>处理时间：</label>
                    <span>{{ $report->handle_time?->format('Y-m-d H:i:s') ?? '-' }}</span>
                </div>
                <div class="info-item">
                    <label>处罚级别：</label>
                    <span>
                        @php
                        $penaltyMap = [0 => '无处罚', 1 => '轻微', 2 => '一般', 3 => '严重', 4 => '极严重'];
                        @endphp
                        {{ $penaltyMap[$report->penalty_level] ?? '未知' }}
                    </span>
                </div>
            </div>
            @if($report->handle_remark)
            <div style="margin-top: 12px;">
                <label style="color: var(--text-secondary);">处理意见：</label>
                <div class="description-block" style="margin-top: 6px;">{{ $report->handle_remark }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- 申诉信息卡（动态加载） -->
    <div class="layui-card" id="appealCard" style="display:none;">
        <div class="layui-card-header"><i class="fa fa-legal"></i> 申诉信息</div>
        <div class="layui-card-body" id="appealContent"></div>
    </div>

    @if($report->handle_status == 0)
    <!-- 操作区（仅待处理状态） -->
    <div class="layui-card">
        <div class="layui-card-header"><i class="fa fa-cog"></i> 处理操作</div>
        <div class="layui-card-body">
            <form class="layui-form" lay-filter="handleForm" id="handleForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">处理结果</label>
                    <div class="layui-input-block">
                        <input type="radio" name="result_type" value="approve" title="通过举报" checked>
                        <div class="layui-form-mid layui-word-aux">对违规软件进行处罚</div>
                        <input type="radio" name="result_type" value="reject" title="驳回举报">
                        <div class="layui-form-mid layui-word-aux">举报不成立，驳回此举报</div>
                    </div>
                </div>
                <div class="layui-form-item" id="penaltyRow">
                    <label class="layui-form-label">处罚级别</label>
                    <div class="layui-input-block">
                        <select name="penalty_level">
                            <option value="1">轻微</option>
                            <option value="2">一般</option>
                            <option value="3">严重</option>
                            <option value="4">极严重</option>
                        </select>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">处理意见</label>
                    <div class="layui-input-block">
                        <textarea name="handle_remark" class="layui-textarea" rows="3" placeholder="请输入处理意见（必填）" lay-verify="required" lay-reqtext="请输入处理意见"></textarea>
                    </div>
                </div>
                <div class="layui-form-item">
                    <div class="layui-input-block">
                        <button type="button" class="layui-btn" lay-submit lay-filter="submitHandle" data-permission="niuren.boxcode.report.manage">
                            <i class="fa fa-check"></i> 确认处理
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

    var reportId = {{ $report->id }};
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

    $('[data-permission]').each(function () {
        if (!hasPermission($(this).data('permission'))) {
            $(this).remove();
        }
    });

    // 切换处理结果联动处罚级别显隐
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
        var penaltyLevel = resultType === 'reject' ? '0' : data.field.penalty_level;
        var handleRemark = $.trim(data.field.handle_remark);

        if (!handleRemark) {
            layer.msg('请输入处理意见', { icon: 2 });
            return false;
        }

        var $btn = $('button[lay-filter="submitHandle"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 处理中...');
        var loadIdx = layer.load(1);

        $.ajax({
            url: API_BASE + '/report/' + reportId + '/handle',
            method: 'POST',
            data: {
                penalty_level: penaltyLevel,
                handle_remark: handleRemark
            },
            success: function (res) {
                layer.close(loadIdx);
                if (res.code === 0) {
                    layer.msg('处理成功', { icon: 1, time: 1500 }, function () {
                        // 关闭当前 iframe 弹窗
                        var index = parent.layer.getFrameIndex(window.name);
                        parent.layer.close(index);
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

    // 加载申诉信息
    $.ajax({
        url: API_BASE + '/appeal',
        method: 'GET',
        data: { report_id: reportId, limit: 1 },
        success: function (res) {
            if (res.code !== 0 || !Array.isArray(res.data) || res.data.length === 0) return;
            var appeal = res.data[0];

            var reviewStatusMap = { 0: '<span class="layui-badge layui-bg-orange">待审核</span>', 1: '<span class="layui-badge layui-bg-green">已通过</span>', 2: '<span class="layui-badge layui-bg-red">已驳回</span>' };

            var html = '<div class="info-row">'
                + '<div class="info-item"><label>申诉人ID：</label><span>' + (appeal.user_id || '-') + '</span></div>'
                + '<div class="info-item"><label>申诉时间：</label><span>' + (appeal.create_time || '-') + '</span></div>'
                + '<div class="info-item"><label>申诉状态：</label><span>' + (reviewStatusMap[appeal.review_status] || '未知') + '</span></div>'
                + '</div>'
                + '<div style="margin-top:12px;"><label style="color:var(--text-secondary);">申诉理由：</label>'
                + '<div class="description-block" style="margin-top:6px;">' + (appeal.description || appeal.title || '未提供理由') + '</div>'
                + '</div>';

            if (appeal.review_status !== 0 && appeal.review_remark) {
                html += '<div style="margin-top:12px;"><label style="color:var(--text-secondary);">审核意见：</label>'
                    + '<div class="description-block" style="margin-top:6px;">' + appeal.review_remark + '</div></div>';
            }

            $('#appealContent').html(html);
            $('#appealCard').show();
        }
    });
});
</script>
</body>
</html>