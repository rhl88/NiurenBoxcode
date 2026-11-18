<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * 盒码 · 用户管理
 */
class UsersController extends Controller
{
    use ResponseTrait;
    /**
     * 用户列表页
     */
    public function index()
    {
        return view('niuren.boxcode::Admin.user.index');
    }

    /**
     * 用户分页列表
     */
    public function list(Request $request)
    {
        $query = User::query();

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('username', 'like', "%{$keyword}%")
                    ->orWhere('nickname', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int) $request->input('status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id'       => $item->id,
                'username' => $item->username,
                'nickname' => $item->nickname,
                'email'    => $item->email,
                'phone'    => $item->phone,
                'avatar'   => $item->avatar,
                'group_id' => $item->group_id,
                'status'   => $item->status,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 用户详情
     */
    public function detail($id)
    {
        $user = User::find($id);
        if (! $user) {
            return $this->apiError(40401, '用户不存在');
        }

        return $this->apiSuccess([
            'id'         => $user->id,
            'username'   => $user->username,
            'nickname'   => $user->nickname,
            'email'      => $user->email,
            'phone'      => $user->phone,
            'avatar'     => $user->avatar,
            'gender'     => $user->gender,
            'signature'  => $user->signature,
            'group_id'   => $user->group_id,
            'status'     => $user->status,
            'create_time' => $user->create_time?->format('Y-m-d H:i:s'),
            'update_time' => $user->update_time?->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * 切换用户状态（启用/禁用）
     */
    public function toggleStatus($id)
    {
        $user = User::find($id);
        if (! $user) {
            return $this->apiError(40401, '用户不存在');
        }

        $user->update(['status' => $user->status ? 0 : 1]);

        return $this->apiSuccess(null, '状态已更新');
    }
}