<?php

namespace App\Apps\NiurenBoxcode\Controllers\Home;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Services\SearchService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * 盒码 · 前台搜索
 */
class SearchController extends Controller
{
    use ResponseTrait;

    /**
     * 搜索结果页
     */
    public function index(Request $request)
    {
        $keyword = trim($request->input('q', ''));
        $platform = $request->input('platform', '');
        $orderBy = $request->input('order_by', 'default');
        $license = $request->input('license', '');

        $params = [
            'keyword' => $keyword,
            'platform' => $request->input('platform', ''),
            'category_id' => $request->input('category_id', ''),
            'has_source_code' => $request->input('has_source_code', ''),
            'license' => $license,
            'developer' => $request->input('developer', ''),
            'tag' => $request->input('tag', ''),
            'order_by' => $orderBy,
        ];

        $list = SearchService::search($params, config('apps.niuren.boxcode.home_page_size', 12));
        $licenseOptions = SearchService::licenseOptions();

        return view(
            'niuren.boxcode::Home.search.index',
            compact('keyword', 'list', 'platform', 'orderBy', 'license', 'licenseOptions')
        );
    }

    /**
     * 搜索API（JSON接口，支持全部筛选与排序）
     */
    public function doSearch(Request $request)
    {
        $params = [
            'keyword' => trim($request->input('q', '')),
            'platform' => $request->input('platform', ''),
            'category_id' => $request->input('category_id', ''),
            'has_source_code' => $request->input('has_source_code', ''),
            'license' => $request->input('license', ''),
            'developer' => $request->input('developer', ''),
            'tag' => $request->input('tag', ''),
            'order_by' => $request->input('order_by', 'default'),
        ];

        $list = SearchService::search($params, $request->integer('limit', 12));

        $items = $list->getCollection()->map(function ($item) {
            $tags = $item->tags->pluck('tag_name')->toArray();
            return [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'platform' => $item->platform,
                'icon' => $item->icon,
                'summary' => $item->summary,
                'download_count' => $item->download_count,
                'rating_avg' => $item->rating_avg,
                'rating_count' => $item->rating_count,
                'has_source_code' => $item->has_source_code,
                'open_source_license' => $item->open_source_license,
                'category_name' => $item->category->name ?? '',
                'developer_name' => $item->developer->name ?? '',
                'tags' => $tags,
            ];
        })->values();

        return $this->apiPaginate($items, $list->total(), $list->currentPage(), $list->lastPage());
    }

    /**
     * 搜索建议（软件/标签/开发者联想）
     */
    public function suggest(Request $request)
    {
        $keyword = trim($request->input('q', ''));
        if ($keyword === '') {
            return $this->apiSuccess([]);
        }

        $suggestions = SearchService::suggest($keyword, 8);

        return $this->apiSuccess($suggestions);
    }
}