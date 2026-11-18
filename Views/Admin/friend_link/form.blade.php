<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($link) ? '编辑友链' : '新增友链' }}</title>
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
        .layui-form > .layui-row { height: calc(100vh - 52px); overflow-y: auto; padding: 15px; margin: 0; }
        .bottom { height: 52px; background: var(--bg); border-top: 1px solid var(--border); text-align: right; }
        .bottom .button-container { display: inline-block; line-height: 52px; padding-right: 15px; }
        .bottom .button-container button { margin-left: 10px; }
        .layui-form-label { white-space: nowrap; }
        .logo-preview { width: 60px; height: 60px; border: 1px dashed var(--border); border-radius: 4px; display: none; object-fit: contain; margin-top: 5px; }
        .logo-preview.active { display: block; }
    </style>
</head>
<body>
<form class="layui-form" lay-filter="linkForm" id="linkForm">
    @if(isset($link))
    <input type="hidden" name="id" value="{{ $link->id }}">
    @endif
    <div class="layui-row">
        <div class="layui-form-item">
            <label class="layui-form-label"><span style="color:var(--danger);">*</span> 站点名称</label>
            <div class="layui-input-block">
                <input type="text" name="name" class="layui-input" lay-verify="required" lay-reqtext="请输入站点名称"
                       placeholder="请输入站点名称" maxlength="100" autocomplete="off"
                       value="{{ isset($link) ? $link->name : '' }}">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label"><span style="color:var(--danger);">*</span> URL</label>
            <div class="layui-input-block">
                <input type="text" name="url" class="layui-input" lay-verify="required|url" lay-reqtext="请输入合法的URL地址"
                       placeholder="https://example.com" maxlength="300" autocomplete="off"
                       value="{{ isset($link) ? $link->url : '' }}">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">Logo图片</label>
            <div class="layui-input-block">
                <input type="text" name="logo" id="logo" class="layui-input" placeholder="图片URL，或上传后自动填入" maxlength="500" autocomplete="off"
                       value="{{ isset($link) ? $link->logo : '' }}">
                <img src="{{ isset($link) && $link->logo ? $link->logo : '' }}" class="logo-preview{{ isset($link) && $link->logo ? ' active' : '' }}" id="logoPreview" alt="Logo预览">
                <button type="button" class="layui-btn layui-btn-sm layui-btn-primary" id="btnUploadLogo" style="margin-top:5px;">
                    <i class="fa fa-upload"></i> 上传图片
                </button>
                <button type="button" class="layui-btn layui-btn-sm layui-btn-warm" id="btnRemoveLogo" style="{{ isset($link) && $link->logo ? '' : 'display:none;' }} margin-top:5px;">
                    <i class="fa fa-trash-o"></i> 清除
                </button>
                <input type="file" id="logoFileInput" accept="image/*" style="display:none;">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">排序</label>
            <div class="layui-input-block">
                <input type="number" name="sort" class="layui-input" value="{{ isset($link) ? $link->sort : 0 }}" min="0" max="9999" placeholder="数值越小越靠前" autocomplete="off">
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">描述</label>
            <div class="layui-input-block">
                <textarea name="description" class="layui-textarea" placeholder="友链描述（选填）" rows="2" maxlength="200">{{ isset($link) ? $link->description : '' }}</textarea>
            </div>
        </div>
        <div class="layui-form-item">
            <label class="layui-form-label">状态</label>
            <div class="layui-input-block" style="padding-top:9px;">
                <input type="checkbox" name="status" lay-skin="switch" lay-text="启用|禁用" lay-filter="status"
                       {{ !isset($link) || $link->status == 1 ? 'checked' : '' }}>
            </div>
        </div>
    </div>

    <div class="bottom">
        <div class="button-container">
            <button type="submit" class="layui-btn" lay-submit lay-filter="save" data-permission="niuren.boxcode.friendlink.manage">
                <i class="fa fa-check"></i> 保存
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

    var linkId = {{ isset($link) ? $link->id : 0 }};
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

    // Logo 预览联动
    function renderLogoPreview(url) {
        $('#logoPreview').toggleClass('active', !!url).attr('src', url || '');
        $('#btnRemoveLogo').toggle(!!url);
    }

    // 初始化预览
    var initialLogo = $.trim($('#logo').val());
    if (initialLogo) {
        renderLogoPreview(initialLogo);
    }

    // 图片地址手动输入时更新预览
    $('#logo').on('input', function () {
        renderLogoPreview($.trim($(this).val()));
    });

    // 上传Logo图片
    $('#btnUploadLogo').on('click', function () {
        $('#logoFileInput').trigger('click');
    });

    $('#logoFileInput').on('change', function () {
        var file = this.files[0];
        if (!file) return;

        var formData = new FormData();
        formData.append('files[]', file);

        var loadIndex = layer.load(1);
        $.ajax({
            url: '/api/admin/attachments/upload',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                layer.close(loadIndex);
                var items = (res.data && res.data.success) || [];
                if (items.length && items[0].url) {
                    $('#logo').val(items[0].url);
                    renderLogoPreview(items[0].url);
                    layer.msg('上传成功', { icon: 1, time: 1000 });
                } else {
                    layer.msg(res.message || '上传失败', { icon: 2 });
                }
            },
            error: function (xhr) {
                layer.close(loadIndex);
                var msg = '上传失败';
                try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '上传失败'; } catch(e) {}
                layer.msg(msg, { icon: 2 });
            }
        });
        $(this).val('');
    });

    // 清除Logo
    $('#btnRemoveLogo').on('click', function () {
        $('#logo').val('');
        renderLogoPreview('');
    });

    // 提交表单
    form.on('submit(save)', function (data) {
        var field = data.field;
        var payload = {
            name: $.trim(field.name),
            url: $.trim(field.url),
            logo: $.trim(field.logo || ''),
            description: $.trim(field.description || ''),
            sort: parseInt(field.sort, 10) || 0,
            status: field.status ? 1 : 0
        };

        // 前端校验
        if (!payload.name) {
            layer.msg('请输入站点名称', { icon: 2 });
            return false;
        }
        if (!payload.url) {
            layer.msg('请输入URL地址', { icon: 2 });
            return false;
        }

        var apiUrl = linkId > 0
            ? API_BASE + '/friend-link/' + linkId
            : API_BASE + '/friend-link';
        var method = linkId > 0 ? 'PUT' : 'POST';

        var $btn = $('button[lay-filter="save"]');
        var originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 保存中...');
        var loadIdx = layer.load(1);

        $.ajax({
            url: apiUrl,
            method: method,
            data: payload,
            success: function (res) {
                layer.close(loadIdx);
                if (res.code === 0) {
                    layer.msg(res.msg || '保存成功', { icon: 1, time: 1000 }, function () {
                        // 刷新父页面表格并关闭 iframe
                        var parentTable = parent.layui && parent.layui.table;
                        if (parentTable) {
                            parentTable.reload('linkTable');
                        }
                        var frameIndex = parent.layer.getFrameIndex(window.name);
                        parent.layer.close(frameIndex);
                    });
                } else {
                    layer.msg(res.msg || '保存失败', { icon: 2 });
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
});
</script>
</body>
</html>