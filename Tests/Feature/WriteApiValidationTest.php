<?php

namespace App\Apps\NiurenBoxcode\Tests\Feature;

use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\FriendLink;
use App\Apps\NiurenBoxcode\Tests\BoxcodeTestCase;

/**
 * 写接口验证测试。
 *
 * 按应用开发文档 4.3 节要求，覆盖写接口的 4 类关键验证场景：
 * 1. 必填字段置空拦截（422 校验失败）
 * 2. 合法空值/默认值处理（200 且默认值正确写入）
 * 3. 历史 payload 回放（重复提交的幂等/冲突拦截）
 * 4. 更新时必填字段空值拦截（422 校验失败）
 *
 * 覆盖写接口：分类新增/更新/删除、友链新增/更新/删除。
 */
class WriteApiValidationTest extends BoxcodeTestCase
{
    // ======================== 分类 store ========================

    /**
     * 分类新增 - 必填字段 name 置空应返回 422
     */
    public function test_分类新增必填name为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/category', [
            'name' => '',
            'slug' => 'test-category',
            'platform' => 'pc',
        ])->assertStatus(422);
    }

    /**
     * 分类新增 - 必填字段 slug 置空应返回 422
     */
    public function test_分类新增必填slug为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/category', [
            'name' => '测试分类',
            'slug' => '',
            'platform' => 'pc',
        ])->assertStatus(422);
    }

    /**
     * 分类新增 - 必填字段 platform 置空应返回 422
     */
    public function test_分类新增必填platform为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/category', [
            'name' => '测试分类',
            'slug' => 'test-cat',
            'platform' => '',
        ])->assertStatus(422);
    }

    /**
     * 分类新增 - platform 非法值应返回 422
     */
    public function test_分类新增platform非法值返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/category', [
            'name' => '测试分类',
            'slug' => 'test-cat',
            'platform' => 'invalid',
        ])->assertStatus(422);
    }

    /**
     * 分类新增 - 合法空值/默认值：可选字段不传时应使用默认值
     */
    public function test_分类新增可选字段默认值(): void
    {
        $this->actingAsSuperAdmin();

        $res = $this->postJson('/api/admin/niuren/boxcode/v1/category', [
            'name' => '默认值分类',
            'slug' => 'default-cat',
            'platform' => 'pc',
            // 不传 parent_id / icon / description / sort / status
        ])->assertOk()
            ->assertJsonPath('code', 0);

        $category = Category::query()->find($res->json('data.id'));
        $this->assertNotNull($category);
        $this->assertSame(0, (int) $category->parent_id);
        $this->assertSame('', $category->icon);
        $this->assertSame('', $category->description);
        $this->assertSame(0, (int) $category->sort);
        $this->assertSame(1, (int) $category->status);
    }

    /**
     * 分类新增 - 历史 payload 回放：重复提交同名同平台 slug 应返回 409
     */
    public function test_分类新增重复slug返回409(): void
    {
        $this->actingAsSuperAdmin();

        $payload = [
            'name' => '回放分类',
            'slug' => 'replay-cat',
            'platform' => 'pc',
        ];

        // 第一次：成功
        $this->postJson('/api/admin/niuren/boxcode/v1/category', $payload)
            ->assertOk()
            ->assertJsonPath('code', 0);

        // 第二次：重复 payload 应被 slug 唯一性校验拦截
        $this->postJson('/api/admin/niuren/boxcode/v1/category', $payload)
            ->assertStatus(200)
            ->assertJsonPath('code', 40901);

        // 数据库仅存在一条记录
        $this->assertSame(1, Category::query()
            ->where('platform', 'pc')
            ->where('slug', 'replay-cat')
            ->count());
    }

    // ======================== 分类 update ========================

    /**
     * 分类更新 - 必填字段 name 置空应返回 422
     */
    public function test_分类更新必填name为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::query()->create([
            'parent_id' => 0,
            'name' => '待更新分类',
            'slug' => 'update-cat',
            'platform' => 'pc',
            'icon' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/category/' . $category->id, [
            'name' => '',
            'slug' => 'update-cat',
            'platform' => 'pc',
        ])->assertStatus(422);
    }

    /**
     * 分类更新 - 必填字段 slug 置空应返回 422
     */
    public function test_分类更新必填slug为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::query()->create([
            'parent_id' => 0,
            'name' => '待更新分类2',
            'slug' => 'update-cat2',
            'platform' => 'pc',
            'icon' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/category/' . $category->id, [
            'name' => '待更新分类2',
            'slug' => '',
            'platform' => 'pc',
        ])->assertStatus(422);
    }

    /**
     * 分类更新 - 正常更新成功
     */
    public function test_分类正常更新成功(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::query()->create([
            'parent_id' => 0,
            'name' => '原始名称',
            'slug' => 'original-slug',
            'platform' => 'pc',
            'icon' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/category/' . $category->id, [
            'name' => '更新后名称',
            'slug' => 'updated-slug',
            'platform' => 'web',
        ])->assertOk()
            ->assertJsonPath('code', 0);

        $category->refresh();
        $this->assertSame('更新后名称', $category->name);
        $this->assertSame('updated-slug', $category->slug);
        $this->assertSame('web', $category->platform);
    }

    /**
     * 分类更新 - 不存在的分类应返回 404
     */
    public function test_分类更新不存在返回404(): void
    {
        $this->actingAsSuperAdmin();

        $this->putJson('/api/admin/niuren/boxcode/v1/category/99999', [
            'name' => '不存在的分类',
            'slug' => 'not-exist',
            'platform' => 'pc',
        ])->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }

    // ======================== 分类 destroy ========================

    /**
     * 分类删除 - 无子分类无关联软件时可删除
     */
    public function test_分类删除成功(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::query()->create([
            'parent_id' => 0,
            'name' => '待删除分类',
            'slug' => 'delete-cat',
            'platform' => 'pc',
            'icon' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->deleteJson('/api/admin/niuren/boxcode/v1/category/' . $category->id)
            ->assertOk()
            ->assertJsonPath('code', 0);

        $this->assertNull(Category::query()->find($category->id));
    }

    /**
     * 分类删除 - 不存在的分类应返回 404
     */
    public function test_分类删除不存在返回404(): void
    {
        $this->actingAsSuperAdmin();

        $this->deleteJson('/api/admin/niuren/boxcode/v1/category/99999')
            ->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }

    /**
     * 分类删除 - 历史回放：已删除后再次删除应返回 404
     */
    public function test_分类删除回放已删除返回404(): void
    {
        $this->actingAsSuperAdmin();

        $category = Category::query()->create([
            'parent_id' => 0,
            'name' => '回放删除分类',
            'slug' => 'replay-delete',
            'platform' => 'pc',
            'icon' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        // 第一次：成功删除
        $this->deleteJson('/api/admin/niuren/boxcode/v1/category/' . $category->id)
            ->assertOk()
            ->assertJsonPath('code', 0);

        // 第二次：已不存在
        $this->deleteJson('/api/admin/niuren/boxcode/v1/category/' . $category->id)
            ->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }

    // ======================== 友链 store ========================

    /**
     * 友链新增 - 必填字段 name 置空应返回 422
     */
    public function test_友链新增必填name为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/friend-link', [
            'name' => '',
            'url' => 'https://example.com',
        ])->assertStatus(422);
    }

    /**
     * 友链新增 - 必填字段 url 置空应返回 422
     */
    public function test_友链新增必填url为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $this->postJson('/api/admin/niuren/boxcode/v1/friend-link', [
            'name' => '测试友链',
            'url' => '',
        ])->assertStatus(422);
    }

    /**
     * 友链新增 - 合法空值/默认值：可选字段不传时应使用默认值
     */
    public function test_友链新增可选字段默认值(): void
    {
        $this->actingAsSuperAdmin();

        $res = $this->postJson('/api/admin/niuren/boxcode/v1/friend-link', [
            'name' => '默认值友链',
            'url' => 'https://default.example.com',
            // 不传 logo / description / sort / status
        ])->assertOk()
            ->assertJsonPath('code', 0);

        $link = FriendLink::query()->find($res->json('data.id'));
        $this->assertNotNull($link);
        $this->assertSame('', $link->logo);
        $this->assertSame('', $link->description);
        $this->assertSame(0, (int) $link->sort);
        $this->assertSame(1, (int) $link->status);
    }

    /**
     * 友链新增 - 历史 payload 回放：应创建两条独立记录（友链无唯一性约束）
     */
    public function test_友链新增回放创建两条独立记录(): void
    {
        $this->actingAsSuperAdmin();

        $payload = [
            'name' => '回放友链',
            'url' => 'https://replay.example.com',
        ];

        $res1 = $this->postJson('/api/admin/niuren/boxcode/v1/friend-link', $payload)
            ->assertOk()
            ->assertJsonPath('code', 0);

        $res2 = $this->postJson('/api/admin/niuren/boxcode/v1/friend-link', $payload)
            ->assertOk()
            ->assertJsonPath('code', 0);

        // 友链无唯一性校验，两条记录独立创建
        $this->assertNotSame($res1->json('data.id'), $res2->json('data.id'));
        $this->assertSame(2, FriendLink::query()
            ->where('name', '回放友链')
            ->where('url', 'https://replay.example.com')
            ->count());
    }

    // ======================== 友链 update ========================

    /**
     * 友链更新 - 必填字段 name 置空应返回 422
     */
    public function test_友链更新必填name为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $link = FriendLink::query()->create([
            'name' => '待更新友链',
            'url' => 'https://update.example.com',
            'logo' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id, [
            'name' => '',
            'url' => 'https://update.example.com',
        ])->assertStatus(422);
    }

    /**
     * 友链更新 - 必填字段 url 置空应返回 422
     */
    public function test_友链更新必填url为空返回422(): void
    {
        $this->actingAsSuperAdmin();

        $link = FriendLink::query()->create([
            'name' => '待更新友链2',
            'url' => 'https://update2.example.com',
            'logo' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id, [
            'name' => '待更新友链2',
            'url' => '',
        ])->assertStatus(422);
    }

    /**
     * 友链更新 - 正常更新成功
     */
    public function test_友链正常更新成功(): void
    {
        $this->actingAsSuperAdmin();

        $link = FriendLink::query()->create([
            'name' => '原始友链',
            'url' => 'https://original.example.com',
            'logo' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->putJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id, [
            'name' => '更新后友链',
            'url' => 'https://updated.example.com',
            'description' => '新描述',
            'status' => 0,
        ])->assertOk()
            ->assertJsonPath('code', 0);

        $link->refresh();
        $this->assertSame('更新后友链', $link->name);
        $this->assertSame('https://updated.example.com', $link->url);
        $this->assertSame('新描述', $link->description);
        $this->assertSame(0, (int) $link->status);
    }

    /**
     * 友链更新 - 不存在的友链应返回 404
     */
    public function test_友链更新不存在返回404(): void
    {
        $this->actingAsSuperAdmin();

        $this->putJson('/api/admin/niuren/boxcode/v1/friend-link/99999', [
            'name' => '不存在',
            'url' => 'https://not-exist.example.com',
        ])->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }

    // ======================== 友链 destroy ========================

    /**
     * 友链删除 - 成功删除
     */
    public function test_友链删除成功(): void
    {
        $this->actingAsSuperAdmin();

        $link = FriendLink::query()->create([
            'name' => '待删除友链',
            'url' => 'https://delete.example.com',
            'logo' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->deleteJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id)
            ->assertOk()
            ->assertJsonPath('code', 0);

        $this->assertNull(FriendLink::query()->find($link->id));
    }

    /**
     * 友链删除 - 不存在的友链应返回 404
     */
    public function test_友链删除不存在返回404(): void
    {
        $this->actingAsSuperAdmin();

        $this->deleteJson('/api/admin/niuren/boxcode/v1/friend-link/99999')
            ->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }

    /**
     * 友链删除 - 历史回放：已删除后再次删除应返回 404
     */
    public function test_友链删除回放已删除返回404(): void
    {
        $this->actingAsSuperAdmin();

        $link = FriendLink::query()->create([
            'name' => '回放删除友链',
            'url' => 'https://replay-delete.example.com',
            'logo' => '',
            'description' => '',
            'sort' => 0,
            'status' => 1,
            'create_time' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->deleteJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id)
            ->assertOk()
            ->assertJsonPath('code', 0);

        $this->deleteJson('/api/admin/niuren/boxcode/v1/friend-link/' . $link->id)
            ->assertStatus(200)
            ->assertJsonPath('code', 40401);
    }
}