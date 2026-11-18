<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>盒码设置</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    @include('admin.partials.permission-script')
    <style>
        html, body { height: 100%; margin: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .layui-form { height: 100%; }
        .settings-body { height: calc(100vh - 52px); overflow-y: auto; padding: 15px; }
        .settings-card { margin-bottom: 15px; }
        .settings-card .layui-card-header { font-weight: 600; }
        .layui-form-label { white-space: nowrap; }
        .field-tips { color: #999; font-size: 12px; margin-top: 4px; line-height: 1.5; }
        .bottom { height: 52px; background: var(--bg); border-top: 1px solid var(--border); text-align: right; }
        .bottom .button-container { display: inline-block; line-height: 52px; padding-right: 15px; }
        .bottom .button-container button { margin-left: 10px; }
        .empty-tip { text-align: center; color: #999; padding: 60px 0; }
    </style>
</head>
<body>
<form class="layui-form" lay-filter="settingsForm" id="settingsForm">
    <div class="settings-body">
        @forelse($groups as $group)
        <div class="layui-card settings-card">
            <div class="layui-card-header">{{ $group['title'] }}</div>
            <div class="layui-card-body">
                @foreach($group['items'] as $item)
                @php
                    $code = $item['code'];
                    $type = $item['type'] ?? 'text';
                    $value = $item['value'];
                @endphp
                <div class="layui-form-item">
                    <label class="layui-form-label">{{ $item['name'] }}</label>
                    <div class="layui-input-block">
                        @if($type === 'switch')
                        <input type="hidden" name="config[{{ $code }}]" value="0">
                        <input type="checkbox" name="config[{{ $code }}]" lay-skin="switch" lay-text="开启|关闭"
                               value="1" {{ (string)$value === '1' ? 'checked' : '' }}>
                        @elseif($type === 'select')
                        <select name="config[{{ $code }}]">
                            @foreach($item['options'] ?? [] as $opt)
                            <option value="{{ $opt['value'] }}" {{ (string)$value === (string)$opt['value'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                            @endforeach
                        </select>
                        @elseif($type === 'textarea')
                        <textarea name="config[{{ $code }}]" class="layui-textarea" rows="3">{{ $value }}</textarea>
                        @elseif($type === 'number')
                        <input type="number" name="config[{{ $code }}]" class="layui-input" value="{{ $value }}" autocomplete="off">
                        @else
                        <input type="text" name="config[{{ $code }}]" class="layui-input" value="{{ $value }}" autocomplete="off">
                        @endif
                        @if(!empty($item['tips']))
                        <div class="field-tips">{{ $item['tips'] }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="layui-card settings-card">
            <div class="layui-card-body">
                <div class="empty-tip">暂无可配置项，请确认应用已安装并启用。</div>
            </div>
        </div>
        @endforelse
    </div>

    <div class="bottom">
        <div class="button-container">
            <button type="submit" class="layui-btn" lay-submit lay-filter="save" data-permission="niuren.boxcode.manage">
                <i class="fa fa-check"></i> 保存设置
            </button>
            <button type="reset" class="layui-btn layui-btn-primary">
                <i class="fa fa-refresh"></i> 重置
            </button>
        </div>
    </div>
</form>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['form', 'layer'], function () {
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

    $('[data-permission]').each(function () {
        if (!hasPermission($(this).data('permission'))) {
            $(this).remove();
        }
    });

    form.render();

    // 提交保存
    form.on('submit(save)', function () {
        // switch 字段存在 hidden(0)+checkbox(1) 同名，用 serializeArray 重建映射，后出现者覆盖前者
        var config = {};
        $('#settingsForm').serializeArray().forEach(function (item) {
            var m = item.name.match(/^config\[(.+)\]$/);
            if (m) { config[m[1]] = item.value; }
        });

        if ($.isEmptyObject(config)) {
            layer.msg('没有需要保存的配置', { icon: 2 });
            return false;
        }

        var $btn = $('button[lay-filter="save"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 保存中...');
        var loadIdx = layer.load(1);

        $.ajax({
            url: API_BASE + '/settings',
            method: 'PUT',
            data: { config: config },
            success: function (res) {
                layer.close(loadIdx);
                if (res.code === 0) {
                    layer.msg(res.msg || '保存成功', { icon: 1, time: 1500 });
                } else {
                    layer.msg(res.msg || '保存失败', { icon: 2 });
                }
            },
            error: function (xhr) {
                layer.close(loadIdx);
                var msg = '请求失败';
                try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch (e) {}
                layer.msg(msg, { icon: 2 });
            },
            complete: function () {
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
        return false;
    });
});
</script>
</body>
</html>
