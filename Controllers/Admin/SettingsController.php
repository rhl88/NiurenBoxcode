<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Services\AppManagerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * 盒码 · 应用设置
 *
 * 复用框架 AppManagerService 读写 config_items 应用级配置，
 * 设置页按 manifest 声明的 config_groups 分组渲染，保存走 PUT /settings。
 */
class SettingsController extends Controller
{
    use ResponseTrait;

    /**
     * 应用标识，与 manifest.id 一致
     */
    private const APP_ID = 'niuren.boxcode';

    /**
     * 设置页
     *
     * 读取框架分组配置结构；应用未安装/未启用时优雅降级为空分组，页面仍可渲染。
     */
    public function index(AppManagerService $appManager)
    {
        $resp = $appManager->getAppConfig(self::APP_ID);
        $groups = ($resp['code'] ?? 1) === 0 ? ($resp['data'] ?? []) : [];

        return view('niuren.boxcode::Admin.settings', ['groups' => $groups]);
    }

    /**
     * 保存设置
     *
     * 接收 config[code] => value 映射，交由框架 saveAppConfig 按应用分组作用域更新。
     */
    public function save(Request $request, AppManagerService $appManager)
    {
        $config = $request->input('config', []);

        if (! is_array($config) || empty($config)) {
            return $this->apiError(42201, '没有需要保存的配置');
        }

        $resp = $appManager->saveAppConfig(self::APP_ID, $config);

        if (($resp['code'] ?? 1) === 0) {
            // 配置变更后刷新缓存，确保路由/配置即时生效
            Artisan::call('config:clear');
            Artisan::call('route:clear');

            return $this->apiSuccess(null, $resp['message'] ?? '配置保存成功');
        }

        return $this->apiError($resp['code'] ?? 50001, $resp['message'] ?? '配置保存失败');
    }
}
