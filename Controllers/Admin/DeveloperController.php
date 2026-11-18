<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\NotificationHelper;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\DeveloperApplication;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 盒码 · 开发者管理
 */
class DeveloperController extends Controller
{
    use ResponseTrait;
    /**
     * 开发者列表页
     */
    public function index()
    {
        return view('niuren.boxcode::Admin.developer.index');
    }

    /**
     * 开发者详情页
     */
    public function show($id)
    {
        $developer = Developer::find($id);
        if (! $developer) {
            abort(404, '开发者不存在');
        }

        return view('niuren.boxcode::Admin.developer.show', compact('developer'));
    }

    /**
     * 入驻申请列表页
     */
    public function applications()
    {
        return view('niuren.boxcode::Admin.developer.applications');
    }

    /**
     * 开发者分页列表
     */
    public function list(Request $request)
    {
        $query = Developer::query();

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('identifier', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int) $request->input('status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'identifier' => $item->identifier,
                'name' => $item->name,
                'type' => $item->type,
                'avatar' => $item->avatar,
                'software_count' => $item->software_count,
                'total_downloads' => $item->total_downloads,
                'status' => $item->status,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 开发者详情
     */
    public function detail($id)
    {
        $developer = Developer::find($id);
        if (! $developer) {
            return $this->apiError(40401, '开发者不存在');
        }

        return $this->apiSuccess([
            'id' => $developer->id,
            'user_id' => $developer->user_id,
            'identifier' => $developer->identifier,
            'name' => $developer->name,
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
            'status' => $developer->status,
            'create_time' => $developer->create_time?->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * 切换开发者状态
     */
    public function toggleStatus($id)
    {
        $developer = Developer::find($id);
        if (! $developer) {
            return $this->apiError(40401, '开发者不存在');
        }

        $developer->update(['status' => $developer->status ? 0 : 1]);

        return $this->apiSuccess(null, '状态已更新');
    }

    /**
     * 入驻申请列表
     */
    public function applicationList(Request $request)
    {
        $query = DeveloperApplication::query();

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('identifier', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('review_status') && $request->input('review_status') !== '') {
            $query->where('review_status', (int) $request->input('review_status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'name' => $item->name,
                'identifier' => $item->identifier,
                'type' => $item->type,
                'review_status' => $item->review_status,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 入驻申请详情
     */
    public function showApplication($id)
    {
        $application = DeveloperApplication::find($id);
        if (! $application) {
            return $this->apiError(40401, '申请不存在');
        }

        $data = [
            'id'                => $application->id,
            'user_id'           => $application->user_id,
            'name'              => $application->name,
            'identifier'        => $application->identifier,
            'type'              => $application->type,
            'slogan'            => $application->slogan,
            'introduction'      => $application->introduction,
            'website'           => $application->website,
            'email'             => $application->email,
            'wechat'            => $application->wechat,
            'github'            => $application->github,
            'enterprise_name'   => $application->enterprise_name,
            'enterprise_license'=> $application->enterprise_license,
            'real_name'         => $application->real_name,
            'id_card'           => $application->id_card,
            'review_status'     => $application->review_status,
            'review_remark'     => $application->review_remark,
            'create_time'       => $application->create_time?->format('Y-m-d H:i:s'),
            'review_time'       => $application->review_time?->format('Y-m-d H:i:s'),
        ];

        // 已通过时附带关联的开发者ID
        if ($application->review_status === 1) {
            $developer = Developer::where('user_id', $application->user_id)->first();
            $data['developer_id'] = $developer?->id;
        }

        return $this->apiSuccess($data);
    }

    /**
     * 通过入驻申请
     */
    public function approveApplication($id)
    {
        $application = DeveloperApplication::find($id);
        if (! $application) {
            return $this->apiError(40401, '申请不存在');
        }

        if ($application->review_status !== 0) {
            return $this->apiError(40902, '该申请已处理');
        }

        return DB::transaction(function () use ($application) {
            // 创建开发者记录
            $developer = Developer::create([
                'user_id' => $application->user_id,
                'identifier' => $application->identifier,
                'name' => $application->name,
                'type' => $application->type,
                'slogan' => $application->slogan,
                'introduction' => $application->introduction,
                'website' => $application->website,
                'email' => $application->email,
                'wechat' => $application->wechat,
                'github' => $application->github,
                'enterprise_name' => $application->enterprise_name,
                'enterprise_license' => $application->enterprise_license,
                'real_name' => $application->real_name,
                'id_card' => $application->id_card,
            ]);

            // 更新申请状态
            $application->update([
                'review_status' => 1,
                'review_user_id' => auth()->id(),
                'review_time' => now()->format('Y-m-d H:i:s'),
            ]);

            // 发送入驻审核通过通知
            NotificationHelper::sendDevApplyResult($application->user_id, true);

            return $this->apiSuccess(['developer_id' => $developer->id], '入驻申请已通过');
        });
    }

    /**
     * 驳回入驻申请
     */
    public function rejectApplication(Request $request, $id)
    {
        $request->validate(['review_remark' => 'required|string|max:500']);

        $application = DeveloperApplication::find($id);
        if (! $application) {
            return $this->apiError(40401, '申请不存在');
        }

        $application->update([
            'review_status' => 2,
            'review_remark' => $request->input('review_remark'),
            'review_user_id' => auth()->id(),
            'review_time' => now()->format('Y-m-d H:i:s'),
        ]);

        // 发送入驻审核驳回通知
        NotificationHelper::sendDevApplyResult($application->user_id, false, $request->input('review_remark'));

        return $this->apiSuccess(null, '入驻申请已驳回');
    }
}