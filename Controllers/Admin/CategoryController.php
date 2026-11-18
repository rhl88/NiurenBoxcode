<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Services\CacheService;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 盒码 · 分类管理
 */
class CategoryController extends Controller
{
    use ResponseTrait;
    /**
     * 分类列表页
     */
    public function index()
    {
        return view('niuren.boxcode::Admin.category.index');
    }

    /**
     * 新增分类页
     */
    public function create()
    {
        $topCategories = Category::where('parent_id', 0)->where('status', 1)->orderBy('sort', 'asc')->get();

        return view('niuren.boxcode::Admin.category.form', ['category' => null, 'topCategories' => $topCategories]);
    }

    /**
     * 编辑分类页
     */
    public function edit($id)
    {
        $category = Category::find($id);
        if (! $category) {
            abort(404, '分类不存在');
        }
        $topCategories = Category::where('parent_id', 0)->where('status', 1)->orderBy('sort', 'asc')->get();

        return view('niuren.boxcode::Admin.category.form', compact('category', 'topCategories'));
    }

    /**
     * 分类树形列表
     */
    public function list(Request $request)
    {
        $list = Category::orderBy('sort', 'asc')->orderBy('id', 'asc')->get();

        $tree = $this->buildTree($list, 0);

        return $this->apiSuccess($tree);
    }

    /**
     * 新增分类
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'slug' => 'required|string|max:100',
            'platform' => 'required|string|in:pc,mobile,web,other',
            'parent_id' => 'nullable|integer',
            'icon' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:200',
            'sort' => 'nullable|integer',
            'status' => 'nullable|in:0,1',
        ]);

        // 检查同平台下 slug 唯一性
        $exists = Category::where('platform', $data['platform'])
            ->where('slug', trim($data['slug']))
            ->exists();
        if ($exists) {
            return $this->apiError(40901, '该平台下 slug 已存在');
        }

        $category = Category::create([
            'parent_id' => (int) ($data['parent_id'] ?? 0),
            'name' => trim($data['name']),
            'slug' => trim($data['slug']),
            'platform' => $data['platform'],
            'icon' => $data['icon'] ?? '',
            'description' => $data['description'] ?? '',
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => (int) ($data['status'] ?? 1),
        ]);

        CacheService::clearCategories();

        return $this->apiSuccess(['id' => $category->id], '分类已新增');
    }

    /**
     * 分类详情
     */
    public function show($id)
    {
        $category = Category::find($id);
        if (! $category) {
            return $this->apiError(40401, '分类不存在');
        }

        return $this->apiSuccess($category);
    }

    /**
     * 更新分类
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (! $category) {
            return $this->apiError(40401, '分类不存在');
        }

        $data = $request->validate([
            'name' => 'required|string|max:50',
            'slug' => 'required|string|max:100',
            'platform' => 'required|string|in:pc,mobile,web,other',
            'parent_id' => 'nullable|integer',
            'icon' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:200',
            'sort' => 'nullable|integer',
            'status' => 'nullable|in:0,1',
        ]);

        // 检查同平台下 slug 唯一性（排除自身）
        $exists = Category::where('platform', $data['platform'])
            ->where('slug', trim($data['slug']))
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            return $this->apiError(40901, '该平台下 slug 已存在');
        }

        $category->update([
            'parent_id' => (int) ($data['parent_id'] ?? 0),
            'name' => trim($data['name']),
            'slug' => trim($data['slug']),
            'platform' => $data['platform'],
            'icon' => $data['icon'] ?? '',
            'description' => $data['description'] ?? '',
            'sort' => (int) ($data['sort'] ?? 0),
            'status' => (int) ($data['status'] ?? 1),
        ]);

        CacheService::clearCategories();

        return $this->apiSuccess(['id' => $category->id], '分类已更新');
    }

    /**
     * 删除分类
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        if (! $category) {
            return $this->apiError(40401, '分类不存在');
        }

        // 检查是否存在子分类
        if (Category::where('parent_id', $id)->exists()) {
            return $this->apiError(42201, '存在子分类，无法删除');
        }

        // 检查是否存在关联软件
        if (\App\Apps\NiurenBoxcode\Models\Software::where('category_id', $id)->exists()) {
            return $this->apiError(42201, '存在关联软件，无法删除');
        }

        $category->delete();

        CacheService::clearCategories();

        return $this->apiSuccess(null, '分类已删除');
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
            Category::whereIn('id', $ids)
                ->update(['sort' => DB::raw('CASE id ' . implode(' ', $cases) . ' END')]);
        });

        CacheService::clearCategories();

        return $this->apiSuccess(null, '排序已更新');
    }

    /**
     * 构建分类树
     */
    protected function buildTree($items, int $parentId): array
    {
        $tree = [];
        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $node = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'platform' => $item->platform,
                    'icon' => $item->icon,
                    'description' => $item->description,
                    'sort' => $item->sort,
                    'status' => $item->status,
                    'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
                    'children' => $this->buildTree($items, $item->id),
                ];
                $tree[] = $node;
            }
        }

        return $tree;
    }
}