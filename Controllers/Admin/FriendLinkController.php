<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\FriendLink;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 盒码 · 友链管理
 */
class FriendLinkController extends Controller
{
    use ResponseTrait;
    /**
     * 友链列表页
     */
    public function index()
    {
        return view('niuren.boxcode::Admin.friend_link.index');
    }

    /**
     * 新增友链页
     */
    public function create()
    {
        return view('niuren.boxcode::Admin.friend_link.form', ['link' => null]);
    }

    /**
     * 编辑友链页
     */
    public function edit($id)
    {
        $link = FriendLink::find($id);
        if (! $link) {
            abort(404, '友链不存在');
        }

        return view('niuren.boxcode::Admin.friend_link.form', compact('link'));
    }

    /**
     * 友链分页列表
     */
    public function list(Request $request)
    {
        $query = FriendLink::query();

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where('name', 'like', "%{$keyword}%");
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int) $request->input('status'));
        }

        $list = $query->orderBy('sort', 'asc')
            ->orderBy('id', 'asc')
            ->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'url' => $item->url,
                'logo' => $item->logo,
                'description' => $item->description,
                'sort' => $item->sort,
                'status' => $item->status,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 新增友链
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:300',
            'logo' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:200',
            'sort' => 'nullable|integer',
            'status' => 'nullable|in:0,1',
        ]);

        $link = FriendLink::create([
            'name' => trim($data['name']),
            'url' => trim($data['url']),
            'logo' => $data['logo'] ?? '',
            'description' => $data['description'] ?? '',
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => (int) ($data['status'] ?? 1),
        ]);

        return $this->apiSuccess(['id' => $link->id], '友链已新增');
    }

    /**
     * 友链详情
     */
    public function show($id)
    {
        $link = FriendLink::find($id);
        if (! $link) {
            return $this->apiError(40401, '友链不存在');
        }

        return $this->apiSuccess($link);
    }

    /**
     * 更新友链
     */
    public function update(Request $request, $id)
    {
        $link = FriendLink::find($id);
        if (! $link) {
            return $this->apiError(40401, '友链不存在');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:300',
            'logo' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:200',
            'sort' => 'nullable|integer',
            'status' => 'nullable|in:0,1',
        ]);

        $link->update([
            'name' => trim($data['name']),
            'url' => trim($data['url']),
            'logo' => $data['logo'] ?? '',
            'description' => $data['description'] ?? '',
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => (int) ($data['status'] ?? 1),
        ]);

        return $this->apiSuccess(['id' => $link->id], '友链已更新');
    }

    /**
     * 删除友链
     */
    public function destroy($id)
    {
        $link = FriendLink::find($id);
        if (! $link) {
            return $this->apiError(40401, '友链不存在');
        }

        $link->delete();

        return $this->apiSuccess(null, '友链已删除');
    }

    /**
     * 排序调整
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer',
            'items.*.sort' => 'required|integer',
        ]);

        $items = $request->input('items');
        if (empty($items)) {
            return $this->apiSuccess(null, '排序已更新');
        }

        // 单条 CASE WHEN 批量更新，避免逐行 update 的 N+1；事务保证原子性
        // id/sort 已通过 validate 校验为 integer，内联拼接无注入风险
        DB::transaction(function () use ($items) {
            $cases = [];
            $ids = [];
            foreach ($items as $item) {
                $id = (int) $item['id'];
                $sort = (int) $item['sort'];
                $cases[] = "WHEN {$id} THEN {$sort}";
                $ids[] = $id;
            }
            FriendLink::whereIn('id', $ids)
                ->update(['sort' => DB::raw('CASE id ' . implode(' ', $cases) . ' END')]);
        });

        return $this->apiSuccess(null, '排序已更新');
    }
}