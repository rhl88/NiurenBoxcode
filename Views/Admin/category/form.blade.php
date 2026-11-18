<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category ? '编辑' : '新增' }}分类</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
    <style>
        html, body { height: 100%; margin: 0; overflow: hidden; }
        *, *::before, *::after { box-sizing: border-box; }
        .layui-form { height: 100%; }
        .layui-form > .layui-row { height: calc(100vh - 52px); overflow-y: auto; padding: 15px; margin: 0; }
        .bottom { height: 52px; background: var(--bg); border-top: 1px solid var(--border); text-align: right; }
        .bottom .button-container { display: inline-block; line-height: 52px; padding-right: 15px; }
        .bottom .button-container button { margin-left: 10px; }
        .layui-form-label { white-space: nowrap; }
    </style>
</head>
<body>
    <form class="layui-form" lay-filter="categoryForm">
        <input type="hidden" id="id" name="id" value="{{ $category->id ?? '' }}">

        <div class="layui-row">
            <div class="layui-col-md12">
                <div class="layui-card-body">
                    <div class="layui-form-item">
                        <label class="layui-form-label">名称 *</label>
                        <div class="layui-input-block">
                            <input type="text" name="name" lay-verify="required" placeholder="请输入分类名称" class="layui-input" autocomplete="off" value="{{ $category->name ?? '' }}">
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">平台 *</label>
                        <div class="layui-input-block">
                            <select name="platform" lay-verify="required">
                                <option value="">请选择平台</option>
                                <option value="pc" @if(($category->platform ?? '') === 'pc') selected @endif>PC</option>
                                <option value="mobile" @if(($category->platform ?? '') === 'mobile') selected @endif>移动</option>
                                <option value="web" @if(($category->platform ?? '') === 'web') selected @endif>Web</option>
                                <option value="other" @if(($category->platform ?? '') === 'other') selected @endif>其他</option>
                            </select>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">上级分类</label>
                        <div class="layui-input-block">
                            <select name="parent_id" lay-search="">
                                <option value="0">顶级分类</option>
                                @foreach ($topCategories as $top)
                                <option value="{{ $top->id }}" @if(($category->parent_id ?? 0) == $top->id) selected @endif>{{ $top->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">Slug</label>
                        <div class="layui-input-block">
                            <input type="text" id="slug" name="slug" placeholder="URL 友好标识，留空自动生成" class="layui-input" autocomplete="off" value="{{ $category->slug ?? '' }}" @if($category ?? false) readonly style="background:var(--bg-muted);" @endif>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">排序</label>
                        <div class="layui-input-block">
                            <input type="number" name="sort" placeholder="数字越小越靠前" class="layui-input" autocomplete="off" value="{{ $category->sort ?? 0 }}">
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">描述</label>
                        <div class="layui-input-block">
                            <textarea name="description" placeholder="分类简短描述（选填）" class="layui-textarea" style="min-height:80px;">{{ $category->description ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="layui-form-item">
                        <label class="layui-form-label">状态</label>
                        <div class="layui-input-block">
                            <input type="checkbox" name="status" lay-skin="switch" lay-text="启用|禁用" @if(! $category || (int) $category->status === 1) checked @endif>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom">
            <div class="button-container">
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit lay-filter="save"><i class="layui-icon layui-icon-ok"></i> 提交</button>
                <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm"><i class="layui-icon layui-icon-refresh"></i> 清空</button>
            </div>
        </div>
    </form>

    <script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
    <script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
    <script>
    layui.use(['form', 'jquery', 'layer'], function () {
        var form = layui.form, $ = layui.jquery, layer = layui.layer;
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            statusCode: {
                401: function () { layer.msg('登录已过期', { icon: 2 }, function () { top.location.href = '/admin/login'; }); }
            }
        });

        var editId = $('#id').val();

        // 表单提交
        form.on('submit(save)', function (data) {
            var field = data.field;
            field.status = field.status ? 1 : 0;
            field.sort = parseInt(field.sort) || 0;
            field.parent_id = parseInt(field.parent_id) || 0;
            var url = '/admin/niuren/boxcode/api/category' + (editId ? '/' + editId : '');
            var method = editId ? 'PUT' : 'POST';

            var $btn = $('button[lay-filter="save"]');
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 提交中...');
            var load = layer.load(2);

            $.ajax({
                url: url, type: method, dataType: 'json', data: field,
                success: function (res) {
                    layer.close(load);
                    if (res.code === 0) {
                        layer.msg(res.msg || '保存成功', { icon: 1, time: 1000 }, function () {
                            var index = parent.layer.getFrameIndex(window.name);
                            parent.layui.table.reload('table');
                            setTimeout(function () {
                                parent.layer.close(index);
                            }, 500);
                        });
                    } else {
                        layer.msg(res.msg || '保存失败', { icon: 2 });
                    }
                },
                error: function (xhr) {
                    layer.close(load);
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