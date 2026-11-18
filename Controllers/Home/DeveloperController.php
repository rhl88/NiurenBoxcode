<?php

namespace App\Apps\NiurenBoxcode\Controllers\Home;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * 盒码 · 前台开发者
 */
class DeveloperController extends Controller
{
    use ResponseTrait;
    /**
     * 开发者主页
     */
    public function index(string $identifier)
    {
        $developer = Developer::enabled()->where('identifier', $identifier)->first();
        if (! $developer) {
            abort(404, '开发者不存在');
        }

        $software = Software::published()
            ->with('category')
            ->where('developer_id', $developer->id)
            ->orderByDesc('id')
            ->paginate(config('apps.niuren.boxcode.home_page_size', 12));

        return view('niuren.boxcode::Home.developer.index', compact('developer', 'software'));
    }

    /**
     * 开发者详情
     */
    public function detail(string $identifier)
    {
        $developer = Developer::enabled()->where('identifier', $identifier)->first();
        if (! $developer) {
            return $this->apiError(40401, '开发者不存在');
        }

        return $this->apiSuccess([
            'id' => $developer->id,
            'name' => $developer->name,
            'identifier' => $developer->identifier,
            'type' => $developer->type,
            'avatar' => $developer->avatar,
            'slogan' => $developer->slogan,
            'introduction' => $developer->introduction,
            'website' => $developer->website,
            'email' => $developer->email,
            'github' => $developer->github,
            'enterprise_name' => $developer->enterprise_name,
            'software_count' => $developer->software_count,
            'total_downloads' => $developer->total_downloads,
        ]);
    }

    /**
     * 开发者软件列表
     */
    public function softwareList(Request $request, string $identifier)
    {
        $developer = Developer::enabled()->where('identifier', $identifier)->first();
        if (! $developer) {
            return $this->apiError(40401, '开发者不存在');
        }

        $list = Software::published()
            ->where('developer_id', $developer->id)
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 12));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'platform' => $item->platform,
                'icon' => $item->icon,
                'summary' => $item->summary,
                'download_count' => $item->download_count,
                'rating_avg' => $item->rating_avg,
            ];
        })->values();

        return $this->apiPaginate($items, $list->total());
    }
}