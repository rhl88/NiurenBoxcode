<?php

namespace App\Apps\NiurenBoxcode\Controllers\Home;

use App\Apps\NiurenBoxcode\Services\CacheService;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * 盒码 · 前台首页与分类
 */
class IndexController extends Controller
{
    use ResponseTrait;
    /**
     * 首页
     */
    public function index()
    {
        $featured = $this->rememberSoftware(CacheService::keyFeatured(), CacheService::TTL_FEATURED, function ($query) {
            return $query->featured()->orderByDesc('sort')->limit(8);
        });
        $latest = $this->rememberSoftware(CacheService::keyLatest(), CacheService::TTL_LATEST, function ($query) {
            return $query->orderByDesc('id')->limit(12);
        });
        $popular = $this->rememberSoftware(CacheService::keyPopular(), CacheService::TTL_POPULAR, function ($query) {
            return $query->orderByDesc('download_count')->limit(12);
        });

        return view('niuren.boxcode::Home.index', compact('featured', 'latest', 'popular'));
    }

    /**
     * 缓存软件 ID 列表并还原为模型集合
     *
     * config/cache.php 的 serializable_classes 为 false，任何对象从缓存取出后都会变成
     * __PHP_Incomplete_Class，导致 Blade 调用 isNotEmpty() 等方法时报错。
     * 因此只缓存 ID 数组（纯标量），取出后按原查询条件还原为 Eloquent 集合，
     * 视图无需改动即可继续依赖 Collection 方法与模型关联。
     *
     * @param  string    $key    缓存键
     * @param  int       $ttl    缓存时长（秒）
     * @param  callable  $scope  在 published() 基础上追加筛选、排序与 limit 的闭包
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function rememberSoftware(string $key, int $ttl, callable $scope)
    {
        $ids = Cache::remember($key, $ttl, function () use ($scope) {
            return $scope(Software::published())->pluck('id')->all();
        });

        if (empty($ids)) {
            return Software::none()->get();
        }

        return $scope(Software::published()->whereIn('id', $ids))->get();
    }

    /**
     * 平台首页
     */
    public function platform(Request $request, string $platform)
    {
        // 验证平台有效性
        $validPlatforms = ['pc', 'mobile', 'web', 'other'];
        if (! in_array($platform, $validPlatforms)) {
            abort(404);
        }

        $categories = Category::enabled()->platform($platform)->topLevel()->orderBy('sort', 'asc')->get();
        $platformMap = ['pc' => 'PC', 'mobile' => '移动', 'web' => 'Web', 'other' => '其他'];
        $platformName = $platformMap[$platform] ?? $platform;

        return view('niuren.boxcode::Home.platform', compact('platform', 'platformName', 'categories'));
    }

    /**
     * 分类列表
     */
    public function category(Request $request, string $platform, string $categorySlug)
    {
        // 验证平台有效性
        $validPlatforms = ['pc', 'mobile', 'web', 'other'];
        if (! in_array($platform, $validPlatforms)) {
            abort(404);
        }

        // 与 platform()/categoryTree()/sitemap() 口径一致，status=0 的禁用分类不对外暴露
        $category = Category::enabled()->where('slug', $categorySlug)->first();
        if (! $category) {
            abort(404, '分类不存在');
        }

        $software = Software::published()
            ->where(function ($q) use ($category) {
                $q->where('category_id', $category->id)
                    ->orWhere('platform_category_id', $category->id);
            })
            ->orderByDesc('sort')
            ->orderByDesc('id')
            ->paginate(config('apps.niuren.boxcode.home_page_size', 12));

        return view('niuren.boxcode::Home.category', compact('platform', 'category', 'software'));
    }

    /**
     * 标签聚合页
     */
    public function tag(string $tag)
    {
        return view('niuren.boxcode::Home.tag', compact('tag'));
    }

    /**
     * 首页推荐数据
     */
    public function featured()
    {
        $list = Cache::remember(CacheService::keyApiFeatured(), CacheService::TTL_FEATURED, function () {
            return Software::published()->featured()->with('currentVersion')->orderByDesc('sort')->limit(8)->get()->map(function ($item) {
                return $this->formatSoftwareItem($item);
            })->all();
        });

        return $this->apiSuccess($list);
    }

    /**
     * 最新上架
     */
    public function latest()
    {
        $list = Cache::remember(CacheService::keyApiLatest(), CacheService::TTL_LATEST, function () {
            return Software::published()->with('currentVersion')->orderByDesc('id')->limit(12)->get()->map(function ($item) {
                return $this->formatSoftwareItem($item);
            })->all();
        });

        return $this->apiSuccess($list);
    }

    /**
     * 热门下载
     */
    public function popular()
    {
        $list = Cache::remember(CacheService::keyApiPopular(), CacheService::TTL_POPULAR, function () {
            return Software::published()->with('currentVersion')->orderByDesc('download_count')->limit(12)->get()->map(function ($item) {
                return $this->formatSoftwareItem($item);
            })->all();
        });

        return $this->apiSuccess($list);
    }

    /**
     * 分类树（前台用）
     */
    public function categoryTree()
    {
        $tree = Cache::remember(CacheService::keyCategoryTree(), CacheService::TTL_CATEGORY_TREE, function () {
            $categories = Category::enabled()->orderBy('sort', 'asc')->get();

            $result = [];
            foreach ($categories as $cat) {
                if ($cat->parent_id == 0) {
                    $result[$cat->platform][] = [
                        'id' => $cat->id,
                        'name' => $cat->name,
                        'slug' => $cat->slug,
                        'children' => $categories->where('parent_id', $cat->id)->map(function ($c) {
                            return ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug];
                        })->values()->toArray(),
                    ];
                }
            }

            return $result;
        });

        return $this->apiSuccess($tree);
    }

    /**
     * 格式化软件列表项
     */
    protected function formatSoftwareItem(Software $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'slug' => $item->slug,
            'platform' => $item->platform,
            'icon' => $item->icon,
            'summary' => $item->summary,
            'has_source_code' => $item->has_source_code,
            'download_count' => $item->download_count,
            'rating_avg' => $item->rating_avg,
            'rating_count' => $item->rating_count,
            'current_version' => $item->currentVersion?->version_no ?? '',
        ];
    }

    /**
     * robots.txt
     */
    public function robots()
    {
        // sitemap 路由注册在前台访问前缀组内，必须经 boxcode_url() 生成才能匹配实际路由
        $sitemapUrl = url(boxcode_url('/sitemap.xml'));
        $content = "User-agent: *\nAllow: /\nSitemap: {$sitemapUrl}\n";

        return response($content, 200)->header('Content-Type', 'text/plain; charset=utf-8');
    }

    /**
     * XML Sitemap
     */
    public function sitemap()
    {
        $xml = Cache::remember(CacheService::keySitemap(), CacheService::TTL_SITEMAP, function () {
            // 前台路由带访问前缀（path 模式）或绑定子域名（domain 模式），
            // 统一经 boxcode_url() 生成，避免输出站点根路径导致收录到无法访问的地址
            $baseUrl = url(boxcode_url());
            $maxUrls = CacheService::SITEMAP_MAX_URLS;
            $count = 0;

            $buffer = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $buffer .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

            // 首页
            $buffer .= $this->buildSitemapUrl($baseUrl, null, 'daily', '1.0');
            $count++;

            // 平台页
            foreach (['pc', 'mobile', 'web', 'other'] as $platform) {
                $buffer .= $this->buildSitemapUrl("{$baseUrl}/{$platform}", null, 'daily', '0.8');
                $count++;
            }

            // 分类页（cursor 流式遍历，避免全量载入内存）
            Category::enabled()
                ->select(['slug', 'platform', 'update_time'])
                ->cursor()
                ->each(function ($cat) use (&$buffer, &$count, $baseUrl, $maxUrls) {
                    if ($count >= $maxUrls) {
                        return false;
                    }
                    $platform = $cat->platform ?: 'pc';
                    $buffer .= $this->buildSitemapUrl(
                        "{$baseUrl}/{$platform}/{$cat->slug}",
                        $cat->update_time?->format('Y-m-d'),
                        'weekly',
                        '0.7'
                    );
                    $count++;
                });

            // 软件详情页（cursor 流式遍历，受 50000 上限约束，避免大数据量内存溢出）
            Software::published()
                ->select(['id', 'slug', 'update_time'])
                ->orderByDesc('id')
                ->cursor()
                ->each(function ($soft) use (&$buffer, &$count, $baseUrl, $maxUrls) {
                    if ($count >= $maxUrls) {
                        return false;
                    }
                    $buffer .= $this->buildSitemapUrl(
                        "{$baseUrl}/software/{$soft->slug}",
                        $soft->update_time?->format('Y-m-d'),
                        'weekly',
                        '0.9'
                    );
                    $count++;
                });

            $buffer .= '</urlset>';

            return $buffer;
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * 法律文件页面
     */
    public function legalPage(string $page)
    {
        $allowed = ['terms', 'privacy', 'license', 'disclaimer', 'dmca'];
        if (! in_array($page, $allowed)) {
            abort(404);
        }

        return view("niuren.boxcode::Home.legal.{$page}");
    }

    /**
     * 构建 Sitemap URL 条目
     */
    private function buildSitemapUrl(string $loc, ?string $lastmod, string $changefreq, string $priority): string
    {
        $xml = "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
        if ($lastmod) {
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
        }
        $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
        $xml .= "    <priority>{$priority}</priority>\n";
        $xml .= "  </url>\n";

        return $xml;
    }
}