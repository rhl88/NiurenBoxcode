<?php

namespace App\Apps\NiurenBoxcode\Tests\Feature;

use App\Apps\NiurenBoxcode\Tests\BoxcodeTestCase;

/**
 * 盒码设置（应用级配置管理）认证、权限与页面渲染测试。
 *
 * 覆盖：保存接口未认证拦截、无权限管理员拦截、超管访问设置页渲染。
 * 说明：测试环境（sqlite :memory:）应用未安装，getAppConfig/saveAppConfig 返回业务错误码，
 * 故聚焦权限拦截与路由/控制器/视图联通性，不做重型配置种子。
 */
class SettingsTest extends BoxcodeTestCase
{
    /**
     * 保存设置接口未认证应返回 401
     */
    public function test_保存设置接口未认证返回401(): void
    {
        $this->putJson('/api/admin/niuren/boxcode/v1/settings', [
            'config' => ['app_niuren_boxcode_site_name' => '盒码'],
        ])->assertStatus(401);
    }

    /**
     * 不含盒码权限的普通管理员保存设置应被应用中间件拦截返回 403
     */
    public function test_无权限管理员保存设置返回403(): void
    {
        $this->actingAsPlainAdmin();

        $this->putJson('/api/admin/niuren/boxcode/v1/settings', [
            'config' => ['app_niuren_boxcode_site_name' => '盒码'],
        ])->assertStatus(403)->assertJsonPath('code', 40101);
    }

    /**
     * 超级管理员访问设置页应返回 200（应用未安装时优雅降级为空分组）
     */
    public function test_超管访问设置页面返回200(): void
    {
        $this->actingAsSuperAdmin();

        $this->get('/admin/niuren/boxcode/settings')->assertOk();
    }

    /**
     * 超级管理员保存设置接口可达（未被权限中间件拦截），返回统一响应结构
     */
    public function test_超管保存设置接口可达返回统一结构(): void
    {
        $this->actingAsSuperAdmin();

        $this->putJson('/api/admin/niuren/boxcode/v1/settings', [
            'config' => ['app_niuren_boxcode_site_name' => '盒码'],
        ])->assertOk()->assertJsonStructure(['code', 'msg', 'data', 'timestamp']);
    }
}
