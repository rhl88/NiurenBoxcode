<?php

namespace App\Apps\NiurenBoxcode\Tests\Feature;

use App\Apps\NiurenBoxcode\Tests\BoxcodeTestCase;

/**
 * 后台管理 API 认证与权限测试。
 *
 * 覆盖：未认证拦截、超管放行、以及应用级权限中间件（B09）对无权限管理员的拦截。
 */
class ApiTest extends BoxcodeTestCase
{
    /**
     * 后台软件列表接口未认证应返回 401
     */
    public function test_后台软件列表接口未认证返回401(): void
    {
        $this->getJson('/api/admin/niuren/boxcode/v1/software')
            ->assertStatus(401);
    }

    /**
     * 超级管理员访问后台软件列表应返回 200 且为统一表格响应结构
     */
    public function test_超管访问后台软件列表返回200(): void
    {
        $this->actingAsSuperAdmin();

        $this->getJson('/api/admin/niuren/boxcode/v1/software')
            ->assertOk()
            ->assertJsonStructure(['code', 'msg', 'count', 'data', 'timestamp']);
    }

    /**
     * 不含盒码权限的普通管理员访问后台软件列表应被应用中间件拦截返回 403（验证 B09）
     */
    public function test_无权限管理员访问后台软件列表返回403(): void
    {
        $this->actingAsPlainAdmin();

        $this->getJson('/api/admin/niuren/boxcode/v1/software')
            ->assertStatus(403)
            ->assertJsonPath('code', 40101);
    }
}
