<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>开发者详情</title>
    <link rel="stylesheet" href="{{ asset('CmsProUi/component/pear/css/pear.css') }}">
    <link rel="stylesheet" href="{{ asset('CmsProUi/font-awesome/4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('Admin/css/reset.css') }}">
</head>
<body>
<div class="pear-container" style="padding:15px;">

    {{-- 返回按钮 --}}
    <div style="margin-bottom:15px;">
        <button type="button" class="layui-btn layui-btn-sm" onclick="closeWin()"><i class="fa fa-arrow-left"></i> 返回</button>
    </div>

    {{-- 基本信息卡 --}}
    <div class="layui-card">
        <div class="layui-card-header">基本信息</div>
        <div class="layui-card-body">
            <table class="layui-table" lay-skin="nob">
                <colgroup>
                    <col width="120">
                    <col>
                </colgroup>
                <tbody>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">名称</td>
                        <td>{{ $developer->name }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">标识</td>
                        <td>{{ $developer->identifier }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">类型</td>
                        <td>{{ $developer->type == 1 ? '个人' : '企业' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">头像</td>
                        <td>
                            @if($developer->avatar)
                            <img src="{{ $developer->avatar }}" alt="头像" style="width:80px;height:80px;border-radius:4px;object-fit:cover;">
                            @else
                            <span class="layui-badge layui-bg-gray">未设置</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">简介</td>
                        <td>{{ $developer->slogan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">详细介绍</td>
                        <td>{{ $developer->introduction ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">官网</td>
                        <td>{{ $developer->website ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">联系邮箱</td>
                        <td>{{ $developer->email ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">微信</td>
                        <td>{{ $developer->wechat ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">GitHub</td>
                        <td>{{ $developer->github ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">软件数量</td>
                        <td>{{ $developer->software_count }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">总下载量</td>
                        <td>{{ $developer->total_downloads }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">状态</td>
                        <td>
                            @if($developer->status == 1)
                            <span class="layui-badge layui-bg-green">正常</span>
                            @else
                            <span class="layui-badge layui-bg-gray">禁用</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- 企业认证信息卡（仅企业类型显示） --}}
    @if($developer->type == 2)
    <div class="layui-card">
        <div class="layui-card-header">企业认证信息</div>
        <div class="layui-card-body">
            <table class="layui-table" lay-skin="nob">
                <colgroup>
                    <col width="120">
                    <col>
                </colgroup>
                <tbody>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">企业名称</td>
                        <td>{{ $developer->enterprise_name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">营业执照</td>
                        <td>
                            @if($developer->enterprise_license)
                            <img src="{{ $developer->enterprise_license }}" alt="营业执照" style="max-width:300px;max-height:200px;border-radius:4px;object-fit:contain;">
                            @else
                            <span class="layui-badge layui-bg-gray">未上传</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="layui-text-right" style="font-weight:bold;">实名</td>
                        <td>{{ $developer->real_name ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- 归属软件列表 --}}
    <div class="layui-card">
        <div class="layui-card-header">归属软件列表</div>
        <div class="layui-card-body">
            <table class="layui-table" lay-skin="line">
                <thead>
                    <tr>
                        <th>软件名称</th>
                        <th>平台</th>
                        <th>状态</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($developer->software as $soft)
                    <tr>
                        <td>{{ $soft->name }}</td>
                        <td>{{ $soft->platform ?: '-' }}</td>
                        <td>
                            @if($soft->status == 1)
                            <span class="layui-badge layui-bg-green">启用</span>
                            @else
                            <span class="layui-badge layui-bg-gray">禁用</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="layui-text-center">暂无归属软件</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="{{ asset('CmsProUi/component/layui/layui.js') }}"></script>
<script src="{{ asset('CmsProUi/component/pear/pear.js') }}"></script>
<script>
layui.use(['jquery', 'layer'], function () {
    var $ = layui.jquery, layer = layui.layer;

    // 关闭当前弹窗
    window.closeWin = function () {
        var index = parent.layer.getFrameIndex(window.name);
        parent.layer.close(index);
    };
});
</script>
</body>
</html>