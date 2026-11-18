<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>盒码 · 软件表单</title>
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
        .img-preview { display: inline-block; margin: 5px 10px 5px 0; position: relative; }
        .img-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); }
        .img-preview .img-remove { position: absolute; top: -6px; right: -6px; width: 18px; height: 18px; background: var(--danger); color: var(--bg); border-radius: 50%; text-align: center; line-height: 18px; font-size: 12px; cursor: pointer; display: none; }
        .img-preview:hover .img-remove { display: block; }
    </style>
</head>
<body>
    <form class="layui-form" lay-filter="softwareForm">
        <input type="hidden" id="id" name="id" value="{{ $software['id'] ?? '' }}">
        <div class="layui-row">
            <div class="layui-col-md12">
                <div class="layui-card-body layui-row">
                    <div class="layui-col-md12">
                        <div class="layui-form-item">
                            <label class="layui-form-label">软件名称</label>
                            <div class="layui-input-block">
                                <input type="text" name="name" lay-verify="required" placeholder="请输入软件名称" class="layui-input" autocomplete="off" value="{{ $software['name'] ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">唯一标识</label>
                            <div class="layui-input-block">
                                <input type="text" name="slug" lay-verify="required" placeholder="英文标识，如 my-software" class="layui-input" autocomplete="off" value="{{ $software['slug'] ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">分类</label>
                            <div class="layui-input-block">
                                <select name="category_id" lay-verify="required" lay-search>
                                    <option value="">请选择分类</option>
                                    @if(!empty($categories))
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat['id'] }}" @if(isset($software) && ($software['category_id'] ?? '') == $cat['id']) selected @endif>{{ $cat['name'] }}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">平台</label>
                            <div class="layui-input-block">
                                <select name="platform" lay-verify="required">
                                    <option value="">请选择平台</option>
                                    <option value="pc" @if(isset($software) && ($software['platform'] ?? '') === 'pc') selected @endif>PC</option>
                                    <option value="mobile" @if(isset($software) && ($software['platform'] ?? '') === 'mobile') selected @endif>移动</option>
                                    <option value="web" @if(isset($software) && ($software['platform'] ?? '') === 'web') selected @endif>Web</option>
                                    <option value="other" @if(isset($software) && ($software['platform'] ?? '') === 'other') selected @endif>其他</option>
                                </select>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">描述</label>
                            <div class="layui-input-block">
                                <textarea name="description" placeholder="请输入软件描述" class="layui-textarea" style="min-height:80px;">{{ $software['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">图标</label>
                            <div class="layui-input-block">
                                <input type="hidden" name="icon" id="iconUrl" value="{{ $software['icon'] ?? '' }}">
                                <button type="button" class="layui-btn layui-btn-sm" id="btnUploadIcon">
                                    <i class="fa fa-upload"></i> 上传
                                </button>
                                <button type="button" class="layui-btn layui-btn-sm layui-btn-primary" id="btnChooseIcon">
                                    <i class="fa fa-folder-open"></i> 选择
                                </button>
                                <button type="button" class="layui-btn layui-btn-sm layui-btn-danger" id="btnRemoveIcon" style="@if(empty($software['icon'])) display:none; @endif">
                                    <i class="fa fa-close"></i> 移除
                                </button>
                                <div style="margin-top:8px;" id="iconPreview">
                                    @if(!empty($software['icon']))
                                    <img src="{{ $software['icon'] }}" style="width:80px;height:80px;object-fit:cover;border-radius:4px;border:1px solid var(--border);">
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">截图</label>
                            <div class="layui-input-block">
                                <input type="hidden" name="screenshots" id="screenshotsVal" value="{{ isset($software['screenshots']) ? (is_array($software['screenshots']) ? json_encode($software['screenshots']) : $software['screenshots']) : '' }}">
                                <button type="button" class="layui-btn layui-btn-sm" id="btnUploadScreenshot">
                                    <i class="fa fa-upload"></i> 上传
                                </button>
                                <button type="button" class="layui-btn layui-btn-sm layui-btn-primary" id="btnChooseScreenshot">
                                    <i class="fa fa-folder-open"></i> 选择
                                </button>
                                <div style="margin-top:8px;" id="screenshotPreview">
                                    @if(!empty($software['screenshots']))
                                        @php $ssList = is_array($software['screenshots']) ? $software['screenshots'] : json_decode($software['screenshots'], true); @endphp
                                        @if(is_array($ssList))
                                        @foreach($ssList as $ss)
                                        <div class="img-preview"><img src="{{ $ss }}"><span class="img-remove" data-url="{{ $ss }}"><i class="fa fa-close"></i></span></div>
                                        @endforeach
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">开发者</label>
                            <div class="layui-input-block">
                                <select name="developer_id" id="developerSelect" lay-search>
                                    <option value="">请选择开发者</option>
                                </select>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">SEO标题</label>
                            <div class="layui-input-block">
                                <input type="text" name="seo_title" placeholder="SEO标题" class="layui-input" autocomplete="off" value="{{ $software['seo_title'] ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">SEO描述</label>
                            <div class="layui-input-block">
                                <textarea name="seo_description" placeholder="SEO描述" class="layui-textarea" style="min-height:60px;">{{ $software['seo_description'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">SEO关键词</label>
                            <div class="layui-input-block">
                                <input type="text" name="seo_keywords" placeholder="SEO关键词，逗号分隔" class="layui-input" autocomplete="off" value="{{ $software['seo_keywords'] ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">开源地址</label>
                            <div class="layui-input-block">
                                <input type="text" name="open_source_url" placeholder="开源地址（可选）" class="layui-input" autocomplete="off" value="{{ $software['open_source_url'] ?? '' }}">
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">状态</label>
                            <div class="layui-input-block">
                                <input type="checkbox" name="status" lay-skin="switch" lay-text="已发布|已下架" value="1" @if(!isset($software) || ($software['status'] ?? 1) == 1) checked @endif>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom">
            <div class="button-container">
                <button type="submit" class="layui-btn layui-btn-normal layui-btn-sm" lay-submit lay-filter="save">
                    <i class="layui-icon layui-icon-ok"></i> 提交
                </button>
                <button type="reset" class="layui-btn layui-btn-primary layui-btn-sm">
                    <i class="layui-icon layui-icon-refresh"></i> 清空
                </button>
            </div>
        </div>
    </form>

    <script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
    <script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
    <script>
    layui.use(['form', 'jquery'], function () {
        var form = layui.form, $ = layui.jquery;

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            statusCode: {
                401: function () {
                    parent.layer.msg('登录已过期，请重新登录', { icon: 2, time: 1500 }, function () {
                        top.location.href = '/admin/login';
                    });
                }
            }
        });

        var isEdit = !!(document.getElementById('id').value);

        var screenshotUrls = [];
        (function () {
            var raw = $('#screenshotsVal').val();
            if (raw) {
                try { screenshotUrls = JSON.parse(raw); } catch (e) { screenshotUrls = []; }
            }
        })();

        function renderScreenshots() {
            var html = '';
            screenshotUrls.forEach(function (url) {
                html += '<div class="img-preview"><img src="' + url + '"><span class="img-remove" data-url="' + url + '"><i class="fa fa-close"></i></span></div>';
            });
            $('#screenshotPreview').html(html);
            $('#screenshotsVal').val(JSON.stringify(screenshotUrls));
            bindScreenshotRemove();
        }

        function bindScreenshotRemove() {
            $('#screenshotPreview').off('click', '.img-remove').on('click', '.img-remove', function () {
                var url = $(this).data('url');
                screenshotUrls = screenshotUrls.filter(function (u) { return u !== url; });
                renderScreenshots();
            });
        }

        bindScreenshotRemove();

        // 加载开发者列表
        $.get('/api/admin/niuren/boxcode/v1/developer', function (res) {
            if (res.code === 0 && res.data) {
                var $sel = $('#developerSelect');
                (res.data || []).forEach(function (d) {
                    var selected = isEdit && d.id == '{{ $software['developer_id'] ?? '' }}' ? ' selected' : '';
                    $sel.append('<option value="' + d.id + '"' + selected + '>' + d.name + '</option>');
                });
                form.render('select');
            }
        });

        // 图标上传
        $('#btnUploadIcon').on('click', function () {
            var input = $('<input type="file" accept="image/*" style="display:none;">');
            input.on('change', function () {
                var file = this.files[0];
                if (!file) return;
                var fd = new FormData();
                fd.append('files[]', file);
                $.ajax({
                    url: '/api/admin/attachments/upload',
                    type: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function (res) {
                        if (res.code === 0 && res.data && res.data.success && res.data.success.length) {
                            var url = res.data.success[0].url;
                            $('#iconUrl').val(url);
                            $('#iconPreview').html('<img src="' + url + '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;border:1px solid var(--border);">');
                            $('#btnRemoveIcon').show();
                        } else {
                            parent.layer.msg(res.message || '上传失败', { icon: 2, time: 1500 });
                        }
                    },
                    error: function (xhr) {
                    var msg = '上传请求失败';
                    try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '上传请求失败'; } catch(e) {}
                    parent.layer.msg(msg, { icon: 2, time: 1500 });
                }
                });
            });
            input.trigger('click');
        });

        // 图标选择
        $('#btnChooseIcon').on('click', function () {
            sessionStorage.removeItem('selectedAttachmentUrl');
            sessionStorage.removeItem('selectedAttachmentUrls');
            parent.layer.open({
                type: 2,
                title: '选择图标',
                area: ['90%', '80%'],
                maxmin: true,
                success: function (layero, idx) { parent.layer.full(idx); },
                content: '/admin/attachment?picker=1',
                end: function () {
                    var url = sessionStorage.getItem('selectedAttachmentUrl');
                    if (url) {
                        $('#iconUrl').val(url);
                        $('#iconPreview').html('<img src="' + url + '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;border:1px solid var(--border);">');
                        $('#btnRemoveIcon').show();
                        sessionStorage.removeItem('selectedAttachmentUrl');
                    }
                }
            });
        });

        // 图标移除
        $('#btnRemoveIcon').on('click', function () {
            $('#iconUrl').val('');
            $('#iconPreview').html('');
            $(this).hide();
        });

        // 截图上传统一处理
        $('#btnUploadScreenshot, #btnChooseScreenshot').on('click', function () {
            var isChoose = $(this).is('#btnChooseScreenshot');
            if (isChoose) {
                sessionStorage.removeItem('selectedAttachmentUrl');
                sessionStorage.removeItem('selectedAttachmentUrls');
                parent.layer.open({
                    type: 2,
                    title: '选择截图',
                    area: ['90%', '80%'],
                    maxmin: true,
                    success: function (layero, idx) { parent.layer.full(idx); },
                    content: '/admin/attachment?picker=1',
                    end: function () {
                        var changed = false;
                        var urlsJson = sessionStorage.getItem('selectedAttachmentUrls');
                        if (urlsJson) {
                            try {
                                var urls = JSON.parse(urlsJson);
                                if (urls && urls.length) { urls.forEach(function (u) { if (u) { screenshotUrls.push(u); changed = true; } }); }
                            } catch (e) {}
                            sessionStorage.removeItem('selectedAttachmentUrls');
                        }
                        var url = sessionStorage.getItem('selectedAttachmentUrl');
                        if (url) { screenshotUrls.push(url); changed = true; sessionStorage.removeItem('selectedAttachmentUrl'); }
                        if (changed) { renderScreenshots(); }
                    }
                });
            } else {
                var input = $('<input type="file" accept="image/*" multiple style="display:none;">');
                input.on('change', function () {
                    var files = this.files;
                    if (!files || !files.length) return;
                    var fd = new FormData();
                    for (var i = 0; i < files.length; i++) { fd.append('files[]', files[i]); }
                    $.ajax({
                        url: '/api/admin/attachments/upload',
                        type: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function (res) {
                            if (res.code === 0 && res.data && res.data.success) {
                                res.data.success.forEach(function (item) { screenshotUrls.push(item.url); });
                                renderScreenshots();
                            } else {
                                parent.layer.msg(res.message || '上传失败', { icon: 2, time: 1500 });
                            }
                        },
                        error: function (xhr) {
                            var msg = '上传请求失败';
                            try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '上传请求失败'; } catch(e) {}
                            parent.layer.msg(msg, { icon: 2, time: 1500 });
                        }
                    });
                });
                input.trigger('click');
            }
        });

        // 提交
        form.on('submit(save)', function (data) {
            data.field.status = data.field.status ? 1 : 0;
            data.field.screenshots = screenshotUrls;
            data.field.icon = $('#iconUrl').val();

            var url = isEdit ? '/api/admin/niuren/boxcode/v1/software/' + data.field.id : '/api/admin/niuren/boxcode/v1/software';
            var method = isEdit ? 'PUT' : 'POST';

            var $btn = $('button[lay-filter="save"]');
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> 提交中...');

            $.ajax({
                url: url,
                type: method,
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(data.field),
                success: function (res) {
                    if (res.code === 0) {
                        parent.layer.msg(isEdit ? '编辑成功' : '新增成功', { icon: 1, time: 1000 }, function () {
                            var index = parent.layer.getFrameIndex(window.name);
                            parent.layer.close(index);
                            parent.layui.table.reload('softwareTable');
                        });
                    } else {
                        parent.layer.msg(res.message || '操作失败', { icon: 2, time: 1500 });
                    }
                },
                error: function (xhr) {
                    var msg = '请求失败';
                    try { var resp = JSON.parse(xhr.responseText); msg = resp.message || resp.msg || '请求失败'; } catch(e) {}
                    parent.layer.msg(msg, { icon: 2, time: 1500 });
                },
                complete: function () {
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });
            return false;
        });

        form.render();
    });
    </script>
</body>
</html>