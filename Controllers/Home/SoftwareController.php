<?php

namespace App\Apps\NiurenBoxcode\Controllers\Home;

use App\Apps\NiurenBoxcode\Helpers\NotificationHelper;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Comment;
use App\Apps\NiurenBoxcode\Models\DownloadLog;
use App\Apps\NiurenBoxcode\Models\Favorite;
use App\Apps\NiurenBoxcode\Models\Rating;
use App\Apps\NiurenBoxcode\Models\Report;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Apps\NiurenBoxcode\Models\SoftwareVersion;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

/**
 * 盒码 · 前台软件
 */
class SoftwareController extends Controller
{
    use ResponseTrait;
    /**
     * 软件详情页
     */
    public function detail(string $slug)
    {
        $software = Software::with(['category', 'currentVersion', 'versions', 'screenshots', 'tags', 'developer'])
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $software) {
            abort(404, '软件不存在');
        }

        // 增加浏览量
        $software->increment('view_count');

        // 相关推荐：同分类软件
        $related = Software::published()
            ->where('id', '!=', $software->id)
            ->where('category_id', $software->category_id)
            ->orderByDesc('download_count')
            ->limit(6)
            ->get();

        // 评论
        $comments = Comment::with('children')
            ->visible()
            ->where('software_id', $software->id)
            ->where('parent_id', 0)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        // 用户是否已收藏（需登录）
        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = Favorite::where('user_id', auth()->id())
                ->where('software_id', $software->id)
                ->exists();
        }

        return view('niuren.boxcode::Home.software.detail', compact(
            'software', 'related', 'comments', 'isFavorited'
        ));
    }

    /**
     * 源码详情页
     */
    public function source(string $slug)
    {
        $software = Software::published()->where('slug', $slug)->first();
        if (! $software || ! $software->has_source_code) {
            abort(404, '软件不存在或未提供源码');
        }

        return view('niuren.boxcode::Home.software.source', compact('software'));
    }

    /**
     * 软件分页列表（API）
     */
    public function list(Request $request)
    {
        $query = Software::published();

        if ($request->filled('platform')) {
            $query->where('platform', $request->input('platform'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('has_source_code')) {
            $query->where('has_source_code', $request->input('has_source_code'));
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('summary', 'like', "%{$keyword}%");
            });
        }

        // 排序
        $orderBy = $request->input('order_by', 'default');
        switch ($orderBy) {
            case 'latest':
                $query->orderByDesc('id');
                break;
            case 'downloads':
                $query->orderByDesc('download_count');
                break;
            case 'rating':
                $query->orderByDesc('rating_avg');
                break;
            default:
                $query->orderByDesc('sort')->orderByDesc('id');
        }

        $list = $query->with(['currentVersion', 'category'])->paginate(config('apps.niuren.boxcode.home_page_size', 12));

        $items = $list->getCollection()->map(function ($item) {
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
                'category_name' => $item->category?->name ?? '',
            ];
        })->values();

        return $this->apiPaginate($items, $list->total(), $list->currentPage(), $list->lastPage());
    }

    /**
     * 软件版本列表
     */
    public function versions(string $slug)
    {
        $software = Software::published()->where('slug', $slug)->first();
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $versions = SoftwareVersion::published()
            ->where('software_id', $software->id)
            ->orderByDesc('id')
            ->get()
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'version_no' => $v->version_no,
                    'file_size' => formatFileSize($v->file_size),
                    'source_file_size' => formatFileSize($v->source_file_size),
                    'file_hash' => $v->file_hash,
                    'source_file_hash' => $v->source_file_hash,
                    'changelog' => $v->changelog,
                    'download_count' => $v->download_count,
                    'is_current' => $v->is_current,
                    'create_time' => $v->create_time?->format('Y-m-d H:i:s'),
                ];
            });

        return $this->apiSuccess($versions);
    }

    /**
     * 源码信息
     */
    public function sourceInfo(string $slug)
    {
        $software = Software::published()->where('slug', $slug)->first();
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        return $this->apiSuccess([
            'has_source_code' => $software->has_source_code,
            'open_source_license' => $software->open_source_license,
            'dev_environment' => $software->dev_environment,
            'compile_guide' => $software->compile_guide,
            'source_usage_guide' => $software->source_usage_guide,
            'disclaimer' => $software->disclaimer,
        ]);
    }

    /**
     * 获取下载链接（生成临时签名URL，有效期可配置）
     */
    public function getDownloadUrl(Request $request, string $slug)
    {
        $software = Software::published()->where('slug', $slug)->first();
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $downloadType = (int) $request->input('download_type', 1);
        $versionId   = (int) $request->input('version_id', 0);

        $version = $versionId
            ? SoftwareVersion::published()->where('software_id', $software->id)->where('id', $versionId)->first()
            : $software->currentVersion;

        if (! $version) {
            return $this->apiError(40401, '无可下载版本');
        }

        // 旧版本保留策略：超出保留数的旧版本禁止下载
        if ($versionId) {
            $keepCount = (int) config('apps.niuren.boxcode.old_version_keep', 10);
            $publishCount = SoftwareVersion::published()->where('software_id', $software->id)->count();
            if ($publishCount > $keepCount) {
                $keepIds = SoftwareVersion::published()
                    ->where('software_id', $software->id)
                    ->orderByDesc('id')
                    ->limit($keepCount)
                    ->pluck('id')
                    ->toArray();
                if (! in_array($version->id, $keepIds)) {
                    return $this->apiError(42201, '该版本已过期，仅保留最近 ' . $keepCount . ' 个版本可供下载');
                }
            }
        }

        if ($downloadType == 2 && ! $software->has_source_code) {
            return $this->apiError(42201, '该软件未提供源码');
        }

        $filePath = $downloadType == 2 ? $version->source_file_path : $version->file_path;
        if (! $filePath) {
            return $this->apiError(40401, '文件不存在');
        }

        $expire = (int) config('apps.niuren.boxcode.download_link_expire', 30);

        // 下载频率限制（业务级单IP频控）
        if (config('apps.niuren.boxcode.download_rate_limit_enabled', true)) {
            $ip = $request->ip();
            $limitPerMinute = (int) config('apps.niuren.boxcode.download_rate_limit_per_minute', 10);
            $limitPerHour   = (int) config('apps.niuren.boxcode.download_rate_limit_per_hour', 60);

            $countLastMinute = DownloadLog::where('ip', $ip)
                ->where('create_time', '>=', now()->subMinute()->format('Y-m-d H:i:s'))
                ->count();
            if ($countLastMinute >= $limitPerMinute) {
                return $this->apiError(42901, '下载过于频繁，请稍后再试');
            }

            $countLastHour = DownloadLog::where('ip', $ip)
                ->where('create_time', '>=', now()->subHour()->format('Y-m-d H:i:s'))
                ->count();
            if ($countLastHour >= $limitPerHour) {
                return $this->apiError(42901, '下载次数已达每小时上限，请稍后再试');
            }
        }

        // 生成临时签名URL（路由名含分组前缀 niuren.boxcode.home.，与 Routes/home.php 一致）
        $signedUrl = URL::temporarySignedRoute(
            'niuren.boxcode.home.download.file',
            now()->addMinutes($expire),
            [
                'versionId'   => $version->id,
                'type'        => $downloadType,
                'software_id' => $software->id,
                'slug'        => $slug,
            ]
        );

        return $this->apiSuccess([
            'url'        => $signedUrl,
            'version_id' => $version->id,
            'expire_at'  => now()->addMinutes($expire)->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * 文件下载（验证临时签名，记录下载量，流式输出文件）
     */
    public function downloadFile(Request $request, int $versionId)
    {
        // 校验签名（过期自动返回401）
        if (! $request->hasValidSignature()) {
            abort(401, '下载链接已过期或无效，请返回软件页重新获取');
        }

        $type       = (int) $request->query('type', 1);
        $softwareId = (int) $request->query('software_id', 0);
        $slug       = $request->query('slug', '');

        $version = SoftwareVersion::published()->find($versionId);
        if (! $version) {
            abort(404, '版本不存在或已下架');
        }

        // 旧版本保留策略二次校验
        $keepCount = (int) config('apps.niuren.boxcode.old_version_keep', 10);
        $publishCount = SoftwareVersion::published()->where('software_id', $version->software_id)->count();
        if ($publishCount > $keepCount) {
            $keepIds = SoftwareVersion::published()
                ->where('software_id', $version->software_id)
                ->orderByDesc('id')
                ->limit($keepCount)
                ->pluck('id')
                ->toArray();
            if (! in_array($versionId, $keepIds)) {
                abort(410, '该版本已过期，仅保留最近 ' . $keepCount . ' 个版本可供下载');
            }
        }

        $filePath = $type == 2 ? $version->source_file_path : $version->file_path;
        $fileName = $type == 2 ? ($version->source_file_name ?: basename($filePath))
                               : ($version->file_name ?: basename($filePath));

        if (! $filePath) {
            abort(404, '文件不存在');
        }

        $absPath = public_path(ltrim($filePath, '/'));
        if (! file_exists($absPath)) {
            abort(404, '文件不存在');
        }

        // 记录下载量
        try {
            // 软件下载量 + 版本下载量 + 下载日志 跨三表写入，使用事务保证原子性
            DB::transaction(function () use ($softwareId, $version, $versionId, $type, $request) {
                $software = Software::find($softwareId);
                if ($software) {
                    if ($type == 2) {
                        $software->increment('source_download_count');
                    } else {
                        $software->increment('download_count');
                    }
                }

                // 更新版本下载量
                $version->increment('download_count');

                // 记录下载日志
                DownloadLog::create([
                    'software_id'   => $softwareId,
                    'version_id'    => $versionId,
                    'user_id'       => auth()->check() ? auth()->id() : 0,
                    'download_type' => $type,
                    'ip'            => $request->ip(),
                ]);
            });
        } catch (\Throwable $e) {
            // 日志记录失败不阻塞下载
            \Illuminate\Support\Facades\Log::warning("盒码下载日志记录失败: " . $e->getMessage(), [
                'software_id' => $softwareId,
                'version_id'  => $versionId,
                'ip'          => $request->ip(),
            ]);
        }

        return response()->download($absPath, $fileName);
    }

    /**
     * 下载回调（记录下载量）
     */
    public function downloadCallback(Request $request, string $slug)
    {
        $software = Software::published()->where('slug', $slug)->first();
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $versionId = $request->input('version_id', 0);
        $downloadType = $request->input('download_type', 1);

        // 软件下载量 + 版本下载量 + 下载日志 跨三表写入，使用事务保证原子性
        DB::transaction(function () use ($software, $versionId, $downloadType, $request) {
            if ($downloadType == 2) {
                $software->increment('source_download_count');
            } else {
                $software->increment('download_count');
            }

            // 更新版本下载量
            if ($versionId) {
                SoftwareVersion::where('id', $versionId)->increment('download_count');
            }

            // 记录下载日志
            DownloadLog::create([
                'software_id' => $software->id,
                'version_id' => $versionId,
                'user_id' => auth()->check() ? auth()->id() : 0,
                'download_type' => $downloadType,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return $this->apiSuccess(null, 'ok');
    }

    /**
     * 切换收藏
     */
    public function toggleFavorite(Request $request, $softwareId)
    {
        $userId = auth()->id();

        return DB::transaction(function () use ($userId, $softwareId) {
            $existing = Favorite::where('user_id', $userId)->where('software_id', $softwareId)->first();

            if ($existing) {
                $existing->delete();
                Software::where('id', $softwareId)->decrement('favorite_count');

                return $this->apiSuccess(['favorited' => false], '已取消收藏');
            }

            Favorite::create(['user_id' => $userId, 'software_id' => $softwareId]);
            Software::where('id', $softwareId)->increment('favorite_count');

            return $this->apiSuccess(['favorited' => true], '已收藏');
        });
    }

    /**
     * 收藏列表
     */
    public function favoriteList(Request $request)
    {
        $favorites = Favorite::with('software')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 12));

        $items = $favorites->getCollection()->map(function ($fav) {
            $software = $fav->software;

            return $software ? [
                'id' => $software->id,
                'name' => $software->name,
                'slug' => $software->slug,
                'platform' => $software->platform,
                'icon' => $software->icon,
                'summary' => $software->summary,
                'download_count' => $software->download_count,
                'rating_avg' => $software->rating_avg,
            ] : null;
        })->filter()->values();

        return $this->apiPaginate($items, $favorites->total());
    }

    /**
     * 评分
     */
    public function rate(Request $request, $softwareId)
    {
        $request->validate(['score' => 'required|integer|between:1,5']);

        $userId = auth()->id();
        $score = $request->input('score');

        // 评分写入 + 重算均分 + 更新软件统计 需在同一事务内，避免并发下读己之写竞态
        $avgData = DB::transaction(function () use ($userId, $softwareId, $score) {
            Rating::updateOrCreate(
                ['user_id' => $userId, 'software_id' => $softwareId],
                ['score' => $score]
            );

            // 重新计算平均分
            $avgData = Rating::where('software_id', $softwareId)
                ->selectRaw('AVG(score) as avg_score, COUNT(*) as total_count')
                ->first();

            Software::where('id', $softwareId)->update([
                'rating_avg' => round($avgData->avg_score, 1),
                'rating_count' => $avgData->total_count,
            ]);

            return $avgData;
        });

        return $this->apiSuccess([
            'rating_avg' => round($avgData->avg_score, 1),
            'rating_count' => $avgData->total_count,
        ], '评分成功');
    }

    /**
     * 评论列表
     */
    public function commentList(Request $request, $softwareId)
    {
        $comments = Comment::with('children')
            ->visible()
            ->where('software_id', $softwareId)
            ->where('parent_id', 0)
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 20));

        $items = $comments->getCollection()->map(function ($c) {
            return [
                'id' => $c->id,
                'user_id' => $c->user_id,
                'content' => $c->content,
                'create_time' => $c->create_time?->format('Y-m-d H:i:s'),
                'children' => $c->children->map(function ($child) {
                    return [
                        'id' => $child->id,
                        'user_id' => $child->user_id,
                        'reply_to_user_id' => $child->reply_to_user_id,
                        'content' => $child->content,
                        'create_time' => $child->create_time?->format('Y-m-d H:i:s'),
                    ];
                })->values(),
            ];
        });

        return $this->apiPaginate($items, $comments->total());
    }

    /**
     * 发表评论
     */
    public function commentStore(Request $request, $softwareId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|integer',
            'reply_to_user_id' => 'nullable|integer',
        ]);

        // 多表写入（评论 + 软件评论计数）包裹事务，保证一致性
        $comment = DB::transaction(function () use ($request, $softwareId) {
            $comment = Comment::create([
                'software_id' => $softwareId,
                'user_id' => auth()->id(),
                'parent_id' => $request->input('parent_id', 0),
                'reply_to_user_id' => $request->input('reply_to_user_id', 0),
                'content' => $request->input('content'),
                'status' => 1,
                'ip' => $request->ip(),
            ]);
            Software::where('id', $softwareId)->increment('comment_count');
            return $comment;
        });

        // 发送评论回复通知（best-effort，置于事务外，失败不回滚主写入）
        $replyToUserId = $request->input('reply_to_user_id', 0);
        if ($replyToUserId > 0 && (int) $replyToUserId !== auth()->id()) {
            $software = Software::find($softwareId);
            if ($software) {
                $contentSummary = mb_strlen($request->input('content')) > 50
                    ? mb_substr($request->input('content'), 0, 50) . '...'
                    : $request->input('content');
                NotificationHelper::sendCommentReply(
                    (int) $replyToUserId,
                    $software->name,
                    $software->slug,
                    $contentSummary
                );
            }
        }

        return $this->apiSuccess(
            ['id' => $comment->id, 'create_time' => $comment->create_time->format('Y-m-d H:i:s')],
            '评论成功'
        );
    }

    /**
     * 删除评论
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

        return $this->apiSuccess(null, '评论已删除');
    }

    /**
     * 举报
     */
    public function report(Request $request)
    {
        $request->validate([
            'software_id' => 'required|integer',
            'report_type' => 'required|in:1,2,3,4',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
        ]);

        Report::create([
            'user_id' => auth()->id(),
            'software_id' => $request->input('software_id'),
            'report_type' => $request->input('report_type'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'evidence' => json_encode($request->input('evidence', [])),
            'handle_status' => 0,
            'ip' => $request->ip(),
        ]);

        return $this->apiSuccess(null, '举报已提交，我们会尽快处理');
    }

    /**
     * 软件收录申请
     */
    public function submitRequest(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'platform' => 'required|string|in:pc,mobile,web,other',
            'summary' => 'nullable|string|max:300',
            'website' => 'nullable|string|max:300',
            'description' => 'nullable|string|max:2000',
        ]);

        // 收录申请暂存为待审软件
        $software = Software::create([
            'name' => $request->input('name'),
            'slug' => \Illuminate\Support\Str::slug($request->input('name')) . '-' . uniqid(),
            'category_id' => 0,
            'platform' => $request->input('platform'),
            'icon' => '',
            'summary' => $request->input('summary', ''),
            'description' => $request->input('description', ''),
            'website' => $request->input('website', ''),
            'audit_status' => 0,
        ]);

        return $this->apiSuccess(['id' => $software->id], '收录申请已提交，感谢您的推荐');
    }
}