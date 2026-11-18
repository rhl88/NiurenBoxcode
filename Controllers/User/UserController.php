<?php

namespace App\Apps\NiurenBoxcode\Controllers\User;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Comment;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\DeveloperApplication;
use App\Apps\NiurenBoxcode\Models\Favorite;
use App\Apps\NiurenBoxcode\Models\Report;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 盒码 · 用户端控制器
 * 处理用户中心相关功能：收藏、评论、开发者入驻
 */
class UserController extends Controller
{
    use ResponseTrait;
    // ========== 收藏 ==========

    /**
     * 我的收藏 - 页面
     */
    public function favorites()
    {
        return view('niuren.boxcode::User.favorites');
    }

    /**
     * 我的收藏列表（API）
     */
    public function favoriteList(Request $request)
    {
        $favorites = Favorite::with(['software.currentVersion', 'software.category'])
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 12));

        $items = $favorites->getCollection()->map(function ($fav) {
            $s = $fav->software;
            if (! $s) {
                return null;
            }

            return [
                'favorite_id' => $fav->id,
                'id'         => $s->id,
                'name'       => $s->name,
                'slug'       => $s->slug,
                'platform'   => $s->platform,
                'icon'       => $s->icon,
                'summary'    => $s->summary,
                'has_source_code'  => $s->has_source_code,
                'download_count'   => $s->download_count,
                'rating_avg'       => $s->rating_avg,
                'rating_count'     => $s->rating_count,
                'current_version'  => $s->currentVersion?->version_no ?? '',
                'category_name'    => $s->category?->name ?? '',
                'favorite_time'    => $fav->create_time?->format('Y-m-d H:i:s'),
            ];
        })->filter()->values();

        return $this->apiPaginate($items, $favorites->total(), $favorites->currentPage(), $favorites->lastPage());
    }

    // ========== 评论 ==========

    /**
     * 我的评论 - 页面
     */
    public function comments()
    {
        return view('niuren.boxcode::User.comments');
    }

    /**
     * 我的评论列表（API）
     */
    public function commentList(Request $request)
    {
        $comments = Comment::with('software')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 20));

        $items = $comments->getCollection()->map(function ($c) {
            return [
                'id'            => $c->id,
                'software_id'   => $c->software_id,
                'software_name' => $c->software?->name ?? '已删除的软件',
                'software_slug' => $c->software?->slug ?? '',
                'content'       => $c->content,
                'status'        => $c->status,
                'create_time'   => $c->create_time?->format('Y-m-d H:i:s'),
            ];
        });

        return $this->apiPaginate($items, $comments->total(), $comments->currentPage(), $comments->lastPage());
    }

    /**
     * 删除评论（API）
     */
    public function commentDestroy($commentId)
    {
        $comment = Comment::where('id', $commentId)->where('user_id', auth()->id())->first();
        if (! $comment) {
            return $this->apiError(40401, '评论不存在或无权限');
        }

        // 多表写入（软件评论计数 + 子评论 + 主评论删除）包裹事务，保证一致性
        DB::transaction(function () use ($comment, $commentId) {
            Software::where('id', $comment->software_id)->decrement('comment_count');
            Comment::where('parent_id', $commentId)->delete();
            $comment->delete();
        });

        return $this->apiSuccess(null, '已删除');
    }

    // ========== 开发者入驻 ==========

    /**
     * 开发者入驻申请 - 页面
     */
    public function developerApply()
    {
        return view('niuren.boxcode::User.developer-apply');
    }

    /**
     * 开发者入驻状态查询（API）
     */
    public function developerStatus()
    {
        $userId = auth()->id();

        $developer = Developer::where('user_id', $userId)->first();
        if ($developer) {
            return $this->apiSuccess([
                'status'    => 'approved',
                'developer' => ['name' => $developer->name, 'identifier' => $developer->identifier],
            ]);
        }

        $application = DeveloperApplication::where('user_id', $userId)->orderByDesc('id')->first();
        if ($application) {
            $statusMap = [0 => 'pending', 1 => 'approved', 2 => 'rejected'];

            return $this->apiSuccess([
                    'status'        => $statusMap[$application->review_status] ?? 'unknown',
                    'review_remark' => $application->review_remark,
                    'create_time'   => $application->create_time?->format('Y-m-d H:i:s'),
                ]);
        }

        return $this->apiSuccess(['status' => 'none']);
    }

    /**
     * 开发者入驻申请提交（API）
     */
    public function developerApplySubmit(Request $request)
    {
        $userId = auth()->id();

        // 检查是否已是开发者
        if (Developer::where('user_id', $userId)->exists()) {
            return $this->apiError(40902, '您已是入驻开发者');
        }

        // 检查是否有待审核的申请
        if (DeveloperApplication::where('user_id', $userId)->pending()->exists()) {
            return $this->apiError(40901, '您已有待审核的申请，请耐心等待');
        }

        // 注册时长校验：注册未满7天不可申请入驻
        if (auth()->user()->created_at && auth()->user()->created_at->diffInDays(now()) < 7) {
            return $this->apiError(40903, '注册未满7天，暂不可申请开发者入驻');
        }

        // 违规记录校验：检查用户是否存在有效违规处罚记录
        $hasViolation = Report::where('penalty_level', '>', 0)
            ->whereHas('software', function ($q) use ($userId) {
                $q->whereHas('developer', function ($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })->exists();
        if ($hasViolation) {
            return $this->apiError(40904, '您的账号存在违规记录，暂不可申请开发者入驻');
        }

        // 驳回冷却期校验：最近一次被驳回后需等待30天
        $lastRejected = DeveloperApplication::where('user_id', $userId)
            ->where('review_status', 2)
            ->orderBy('review_time', 'desc')
            ->first();
        if ($lastRejected && $lastRejected->review_time && $lastRejected->review_time->diffInDays(now()) < 30) {
            $remaining = 30 - $lastRejected->review_time->diffInDays(now());
            return $this->apiError(40905, "入驻申请曾被驳回，{$remaining}天后可重新申请");
        }

        $validated = $request->validate([
            'type'              => 'required|integer|in:1,2',
            'identifier'        => 'required|string|max:100',
            'name'              => 'required|string|max:100',
            'slogan'            => 'nullable|string|max:200',
            'introduction'      => 'nullable|string|max:2000',
            'website'           => 'nullable|string|max:300',
            'email'             => 'nullable|string|max:100',
            'wechat'            => 'nullable|string|max:100',
            'github'            => 'nullable|string|max:200',
            'enterprise_name'   => 'required_if:type,2|nullable|string|max:200',
            'enterprise_license'=> 'required_if:type,2|nullable|string|max:200',
            'real_name'         => 'required_if:type,1|nullable|string|max:50',
            'id_card'           => ['required_if:type,1', 'nullable', 'string', 'regex:/^\d{17}[\dXx]$/'],
        ], [
            'id_card.regex' => '身份证号格式不正确，请输入18位有效身份证号',
        ]);

        DeveloperApplication::create([
            'user_id'            => $userId,
            'type'               => $validated['type'],
            'identifier'         => $validated['identifier'],
            'name'               => $validated['name'],
            'slogan'             => $validated['slogan'] ?? '',
            'introduction'       => $validated['introduction'] ?? '',
            'website'            => $validated['website'] ?? '',
            'email'              => $validated['email'] ?? '',
            'wechat'             => $validated['wechat'] ?? '',
            'github'             => $validated['github'] ?? '',
            'enterprise_name'    => $validated['enterprise_name'] ?? '',
            'enterprise_license' => $validated['enterprise_license'] ?? '',
            'real_name'          => $validated['real_name'] ?? '',
            'id_card'            => $validated['id_card'] ?? '',
            'review_status'      => 0,
        ]);

        return $this->apiSuccess(null, '入驻申请已提交，我们将在1-3个工作日内审核');
    }
}