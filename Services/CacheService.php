<?php

namespace App\Apps\NiurenBoxcode\Services;

use Illuminate\Support\Facades\Cache;

/**
 * 盒码 · 缓存服务
 *
 * 统一管理缓存键前缀、TTL 及缓存失效策略。
 */
class CacheService
{
    /** 缓存键前缀 */
    private const PREFIX = 'niuren.boxcode:';

    /** 默认缓存时长（秒） */
    public const TTL_FEATURED = 600;      // 推荐软件 10 分钟
    public const TTL_LATEST = 300;        // 最新上架 5 分钟
    public const TTL_POPULAR = 600;       // 热门下载 10 分钟
    public const TTL_CATEGORY_TREE = 3600; // 分类树 1 小时
    public const TTL_SOFTWARE_DETAIL = 600; // 软件详情 10 分钟
    public const TTL_SITEMAP = 3600;      // sitemap 1 小时

    /** sitemap 单文件 URL 上限（Sitemaps 协议规定单个 sitemap 最多 50000 条） */
    public const SITEMAP_MAX_URLS = 50000;

    /**
     * 首页推荐数据缓存键
     */
    public static function keyFeatured(): string
    {
        return self::PREFIX . 'home:featured';
    }

    /**
     * 最新上架数据缓存键
     */
    public static function keyLatest(): string
    {
        return self::PREFIX . 'home:latest';
    }

    /**
     * 热门下载缓存键
     */
    public static function keyPopular(): string
    {
        return self::PREFIX . 'home:popular';
    }

    /**
     * 首页推荐 API 缓存键
     *
     * 必须与页面版 keyFeatured() 分离：页面版缓存 ID 数组（取出后再还原为模型集合），
     * API 版缓存格式化后的数组，两者结构不同，共用键会互相污染导致前台报错。
     */
    public static function keyApiFeatured(): string
    {
        return self::PREFIX . 'api:home:featured';
    }

    /**
     * 最新上架 API 缓存键
     */
    public static function keyApiLatest(): string
    {
        return self::PREFIX . 'api:home:latest';
    }

    /**
     * 热门下载 API 缓存键
     */
    public static function keyApiPopular(): string
    {
        return self::PREFIX . 'api:home:popular';
    }

    /**
     * 分类树缓存键
     */
    public static function keyCategoryTree(): string
    {
        return self::PREFIX . 'category:tree';
    }

    /**
     * sitemap 缓存键
     */
    public static function keySitemap(): string
    {
        return self::PREFIX . 'sitemap';
    }

    /**
     * 清除全部分类相关缓存
     */
    public static function clearCategories(): void
    {
        Cache::forget(self::keyCategoryTree());
        Cache::forget(self::keySitemap());
    }

    /**
     * 清除全部首页缓存（页面版 + API 版）
     */
    public static function clearHome(): void
    {
        Cache::forget(self::keyFeatured());
        Cache::forget(self::keyLatest());
        Cache::forget(self::keyPopular());
        Cache::forget(self::keyApiFeatured());
        Cache::forget(self::keyApiLatest());
        Cache::forget(self::keyApiPopular());
    }

    /**
     * 软件变更时清除相关缓存（首页 + 详情）
     */
    public static function clearSoftware(string $slug): void
    {
        self::clearHome();
        Cache::forget(self::PREFIX . 'software:detail:' . $slug);
        Cache::forget(self::keySitemap());
    }

    /**
     * 清除本应用全部可枚举的静态缓存键（卸载/重置时使用）
     *
     * 仅清理应用私有缓存，禁止使用 Cache::flush()（会清空全站所有应用缓存）。
     * 软件详情等动态键（software:detail:{slug}）TTL 较短，卸载后路由移除不再被读取，
     * 到期自动失效，无需枚举清理。
     */
    public static function flushApp(): void
    {
        self::clearHome();
        self::clearCategories();
        Cache::forget(self::keySitemap());
    }
}
