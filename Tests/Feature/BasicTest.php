<?php

namespace App\Apps\NiurenBoxcode\Tests\Feature;

use App\Apps\NiurenBoxcode\Tests\BoxcodeTestCase;

/**
 * 前台公开接口与路由约束测试。
 *
 * 覆盖：公开软件列表统一分页响应结构（B07 timestamp）、
 * 下载路由 versionId 纯数字约束（B10 防非法参数触发类型错误）、
 * 前台页面渲染含 cookie-consent 局部视图（C7 命名空间解析回归）。
 */
class BasicTest extends BoxcodeTestCase
{
    /**
     * 前台公开软件列表接口应返回 200 且为统一分页结构
     */
    public function test_前台软件列表接口返回分页结构(): void
    {
        $this->getJson('/api/niuren/boxcode/v1/software')
            ->assertOk()
            ->assertJsonStructure([
                'code',
                'data',
                'total',
                'current_page',
                'last_page',
                'timestamp',
            ]);
    }

    /**
     * 下载路由 versionId 约束为纯数字，非法参数应不匹配路由而返回 404，
     * 而非进入 downloadFile(int $versionId) 触发 TypeError 500（验证 B10）。
     *
     * 注：框架对 HTML 404 走 errors.404 视图并返回状态 200（软 404），
     * 仅 JSON 请求返回真正的 404，故此处用 getJson 断言。
     */
    public function test_下载路由非法版本ID返回404(): void
    {
        $this->getJson('/download/file/abc')->assertNotFound();
    }

    /**
     * 前台页面应正常渲染并包含 cookie-consent 局部视图（验证 C7）。
     *
     * C7 根因：8 个前台 blade 曾误用未注册的命名空间 NiurenBoxcode::，
     * 运行期渲染到 @include 时抛 "No hint path defined" 导致 500。
     * 本用例覆盖无需种子数据即可渲染的平台页、标签页、搜索页，
     * 断言状态 200 且响应含 cookie-consent 特征标记 id="cookieConsent"，
     * 证明 niuren.boxcode 命名空间下的局部视图被正确解析。
     */
    public function test_前台页面渲染包含cookie_consent局部视图(): void
    {
        $pages = ['/pc', '/tag/laravel', '/search'];

        foreach ($pages as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('id="cookieConsent"', false);
        }
    }
}
