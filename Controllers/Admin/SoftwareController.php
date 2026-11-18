<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Services\CacheService;
use App\Apps\NiurenBoxcode\Helpers\NotificationHelper;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Apps\NiurenBoxcode\Models\SoftwareScreenshot;
use App\Apps\NiurenBoxcode\Models\SoftwareTag;
use App\Apps\NiurenBoxcode\Models\SoftwareVersion;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * 盒码 · 软件管理
 */
class SoftwareController extends Controller
{
    use ResponseTrait;
    /**
     * 软件列表页
     */
    public function index()
    {
        $categories = Category::where('status', 1)->orderBy('sort', 'asc')->get();

        return view('niuren.boxcode::Admin.software.index', compact('categories'));
    }

    /**
     * 新增软件页
     */
    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('sort', 'asc')->get();

        return view('niuren.boxcode::Admin.software.form', ['software' => null, 'categories' => $categories]);
    }

    /**
     * 编辑软件页
     */
    public function edit($id)
    {
        $software = Software::with(['versions', 'screenshots', 'tags'])->find($id);
        if (! $software) {
            abort(404, '软件不存在');
        }
        $categories = Category::where('status', 1)->orderBy('sort', 'asc')->get();

        return view('niuren.boxcode::Admin.software.form', compact('software', 'categories'));
    }

    /**
     * 版本管理页
     */
    public function versions($id)
    {
        $software = Software::find($id);
        if (! $software) {
            abort(404, '软件不存在');
        }

        return view('niuren.boxcode::Admin.software.versions', compact('software'));
    }

    /**
     * 审核页
     */
    public function audit($id)
    {
        $software = Software::with(['versions', 'screenshots', 'developer'])->find($id);
        if (! $software) {
            abort(404, '软件不存在');
        }

        return view('niuren.boxcode::Admin.software.audit', compact('software'));
    }

    /**
     * 软件分页列表
     */
    public function list(Request $request)
    {
        $query = Software::with(['category', 'developer', 'versions']);

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('slug', 'like', "%{$keyword}%")
                    ->orWhere('summary', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->input('platform'));
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int) $request->input('status'));
        }

        if ($request->filled('audit_status') && $request->input('audit_status') !== '') {
            $query->where('audit_status', (int) $request->input('audit_status'));
        }

        if ($request->filled('developer_id')) {
            $query->where('developer_id', $request->input('developer_id'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            $currentVersion = $item->versions
                ->where('is_current', 1)
                ->where('audit_status', 1)
                ->first();

            return [
                'id' => $item->id,
                'name' => $item->name,
                'icon' => $item->icon,
                'platform' => $item->platform,
                'category_id' => $item->category_id,
                'category_name' => $item->category?->name ?? '',
                'developer_id' => $item->developer_id,
                'developer_name' => $item->developer?->name ?? '平台收录',
                'has_source_code' => $item->has_source_code,
                'current_version' => $currentVersion?->version_no ?? '',
                'audit_status' => $item->audit_status,
                'status' => $item->status,
                'download_count' => $item->download_count,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
                'update_time' => $item->update_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 新增软件
     */
    public function store(Request $request)
    {
        $data = $this->validateSoftware($request);
        $data['audit_status'] = $this->getDefaultAuditStatus();

        // 软件主记录 + 标签 + 截图 跨三表写入，使用事务保证一致性
        $software = DB::transaction(function () use ($data, $request) {
            $software = Software::create($data);
            $this->syncTags($software->id, $request->input('tags', ''));
            $this->syncScreenshots($software->id, $request->input('screenshots', []));

            return $software;
        });

        CacheService::clearHome();

        return $this->apiSuccess(['id' => $software->id], '软件已新增');
    }

    /**
     * 软件详情
     */
    public function show($id)
    {
        $software = Software::with(['category', 'versions', 'screenshots', 'tags'])->find($id);
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        return $this->apiSuccess([
            'id' => $software->id,
            'name' => $software->name,
            'slug' => $software->slug,
            'category_id' => $software->category_id,
            'platform' => $software->platform,
            'icon' => $software->icon,
            'summary' => $software->summary,
            'description' => $software->description,
            'has_source_code' => $software->has_source_code,
            'open_source_license' => $software->open_source_license,
            'dev_environment' => $software->dev_environment,
            'compile_guide' => $software->compile_guide,
            'source_usage_guide' => $software->source_usage_guide,
            'disclaimer' => $software->disclaimer,
            'website' => $software->website,
            'demo_url' => $software->demo_url,
            'video_url' => $software->video_url,
            'supported_languages' => $software->supported_languages,
            'dev_language' => $software->dev_language,
            'status' => $software->status,
            'is_featured' => $software->is_featured,
            'sort' => $software->sort,
            'seo_title' => $software->seo_title,
            'seo_keywords' => $software->seo_keywords,
            'seo_description' => $software->seo_description,
            'screenshots' => $software->screenshots->map(fn($s) => [
                'id' => $s->id, 'image_url' => $s->image_url, 'alt' => $s->alt,
            ]),
            'tags' => $software->tags->pluck('tag_name')->implode(','),
            'versions' => $software->versions->map(fn($v) => [
                'id' => $v->id,
                'version_no' => $v->version_no,
                'file_name' => $v->file_name,
                'file_size' => $v->file_size,
                'is_current' => $v->is_current,
                'audit_status' => $v->audit_status,
            ]),
        ]);
    }

    /**
     * 更新软件
     */
    public function update(Request $request, $id)
    {
        $software = Software::find($id);
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $data = $this->validateSoftware($request, $id);

        // 软件主记录 + 标签 + 截图 跨三表写入，使用事务保证一致性
        DB::transaction(function () use ($software, $data, $request) {
            $software->update($data);
            $this->syncTags($software->id, $request->input('tags', ''));
            $this->syncScreenshots($software->id, $request->input('screenshots', []));
        });

        CacheService::clearSoftware($software->slug);

        return $this->apiSuccess(['id' => $software->id], '软件已更新');
    }

    /**
     * 删除软件
     */
    public function destroy($id)
    {
        $software = Software::find($id);
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        DB::transaction(function () use ($id, $software) {
            SoftwareVersion::where('software_id', $id)->delete();
            SoftwareScreenshot::where('software_id', $id)->delete();
            SoftwareTag::where('software_id', $id)->delete();
            $software->delete();
        });

        CacheService::clearHome();

        return $this->apiSuccess(null, '软件已删除');
    }

    /**
     * 批量删除软件
     */
    public function batchDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || ! is_array($ids)) {
            return $this->apiError(42201, '请选择要删除的软件');
        }

        DB::transaction(function () use ($ids) {
            $idList = Software::whereIn('id', $ids)->pluck('id')->all();
            if (empty($idList)) {
                return;
            }
            // 批量删除关联数据与主记录，避免逐条循环 DELETE
            SoftwareVersion::whereIn('software_id', $idList)->delete();
            SoftwareScreenshot::whereIn('software_id', $idList)->delete();
            SoftwareTag::whereIn('software_id', $idList)->delete();
            Software::whereIn('id', $idList)->delete();
        });

        CacheService::clearHome();

        return $this->apiSuccess(null, '批量删除完成');
    }

    /**
     * 版本列表
     */
    public function versionList(Request $request, $id)
    {
        $versions = SoftwareVersion::where('software_id', $id)
            ->orderByDesc('id')
            ->get()
            ->map(function ($v) {
                return [
                    'id' => $v->id,
                    'version_no' => $v->version_no,
                    'file_name' => $v->file_name,
                    'file_path' => $v->file_path,
                    'file_size' => $this->formatBytes($v->file_size),
                    'file_size_raw' => $v->file_size,
                    'source_file_name' => $v->source_file_name,
                    'source_file_size' => $this->formatBytes($v->source_file_size),
                    'download_count' => $v->download_count,
                    'is_current' => $v->is_current,
                    'status' => $v->status,
                    'audit_status' => $v->audit_status,
                    'audit_remark' => $v->audit_remark,
                    'changelog' => $v->changelog,
                    'create_time' => $v->create_time?->format('Y-m-d H:i:s'),
                ];
            });

        return $this->apiSuccess($versions);
    }

    /**
     * 新增版本
     */
    public function versionStore(Request $request, $id)
    {
        $request->validate([
            'version_no' => 'required|string|max:30',
            'file_path' => 'required|string|max:500',
            'file_name' => 'required|string|max:200',
            'file_size' => 'nullable|integer',
            'changelog' => 'nullable|string|max:5000|regex:/^##\s+.+\n+###\s+(新增|修复|变更|优化)/m',
        ], [
            'changelog.regex' => '更新日志格式不正确，请以 ## 版本号 开头，使用 ### 新增/修复/变更/优化 分类',
        ]);

        // 若软件尚无当前版本，自动将首个版本设为当前
        $hasCurrent = SoftwareVersion::where('software_id', $id)->where('is_current', 1)->exists();
        $isCurrent = $hasCurrent ? 0 : 1;
        $fileHash = $request->input('file_hash', '');

        // 版本创建 + 安全扫描记录关联 跨两表写入，使用事务保证一致性
        $version = DB::transaction(function () use ($request, $id, $isCurrent, $fileHash) {
            $version = SoftwareVersion::create([
                'software_id' => $id,
                'version_no' => $request->input('version_no'),
                'file_path' => $request->input('file_path'),
                'file_name' => $request->input('file_name'),
                'file_size' => $request->input('file_size', 0),
                'file_hash' => $fileHash,
                'source_file_path' => $request->input('source_file_path', ''),
                'source_file_name' => $request->input('source_file_name', ''),
                'source_file_size' => $request->input('source_file_size', 0),
                'source_file_hash' => $request->input('source_file_hash', ''),
                'changelog' => $request->input('changelog', ''),
                'audit_status' => $this->getDefaultAuditStatus(),
                'download_count' => 0,
                'is_current' => $isCurrent,
            ]);

            // 关联安全扫描记录
            if (! empty($fileHash)) {
                \App\Apps\NiurenBoxcode\Models\SecurityScan::where('file_hash', $fileHash)
                    ->where('software_id', 0)
                    ->update([
                        'software_id' => $id,
                        'version_id'  => $version->id,
                    ]);
            }

            return $version;
        });

        // 通知收藏者软件更新（best-effort，置于事务外，避免邮件Job被困事务）
        $software = Software::find($id);
        if ($software) {
            $favoriteUserIds = \App\Apps\NiurenBoxcode\Models\Favorite::where('software_id', $id)
                ->pluck('user_id')->toArray();
            if (! empty($favoriteUserIds)) {
                \App\Apps\NiurenBoxcode\Helpers\NotificationHelper::sendUpdateReminder(
                    $favoriteUserIds,
                    $software->name,
                    $software->slug,
                    $request->input('version_no')
                );
            }
        }

        CacheService::clearHome();

        return $this->apiSuccess(['id' => $version->id], '版本已新增');
    }

    /**
     * 更新版本
     */
    public function versionUpdate(Request $request, $id, $versionId)
    {
        $version = SoftwareVersion::where('software_id', $id)->where('id', $versionId)->first();
        if (! $version) {
            return $this->apiError(40401, '版本不存在');
        }

        $request->validate([
            'version_no' => 'required|string|max:30',
            'file_path' => 'required|string|max:500',
            'file_name' => 'nullable|string|max:200',
            'changelog' => 'nullable|string|max:5000|regex:/^##\s+.+\n+###\s+(新增|修复|变更|优化)/m',
        ], [
            'changelog.regex' => '更新日志格式不正确，请以 ## 版本号 开头，使用 ### 新增/修复/变更/优化 分类',
        ]);

        $version->update([
            'version_no' => $request->input('version_no'),
            'file_path' => $request->input('file_path'),
            'file_name' => $request->input('file_name', ''),
            'changelog' => $request->input('changelog', ''),
        ]);

        CacheService::clearHome();

        return $this->apiSuccess(['id' => $version->id], '版本已更新');
    }

    /**
     * 删除版本
     */
    public function versionDestroy($id, $versionId)
    {
        $version = SoftwareVersion::where('software_id', $id)->where('id', $versionId)->first();
        if (! $version) {
            return $this->apiError(40401, '版本不存在');
        }

        // 当前版本不允许直接删除，须先切换为其他版本
        if ($version->is_current == 1) {
            $totalVersions = SoftwareVersion::where('software_id', $id)->count();
            if ($totalVersions > 1) {
                return $this->apiError(40001, '当前版本不允许删除，请先将其他版本设为当前版本后再操作');
            }
        }

        $version->delete();

        CacheService::clearHome();

        return $this->apiSuccess(null, '版本已删除');
    }

    /**
     * 设为当前版本（版本回退）
     */
    public function versionSetCurrent($id, $versionId)
    {
        $version = SoftwareVersion::where('software_id', $id)->where('id', $versionId)->first();
        if (! $version) {
            return $this->apiError(40401, '版本不存在');
        }

        if ($version->is_current == 1) {
            return $this->apiSuccess(['id' => $version->id], '已是当前版本，无需重复设置');
        }

        DB::transaction(function () use ($id, $version) {
            // 取消当前版本标识
            SoftwareVersion::where('software_id', $id)->where('is_current', 1)->update(['is_current' => 0]);
            // 设置新当前版本
            $version->update(['is_current' => 1]);
        });

        CacheService::clearHome();

        return $this->apiSuccess(['id' => $version->id], '已设为当前版本');
    }

    /**
     * 审核软件
     */
    public function doAudit(Request $request, $id)
    {
        $request->validate([
            'audit_result' => 'required|integer|in:1,2',
            'audit_remark' => 'required|string|max:500',
        ], [
            'audit_result.required' => '请选择审核结果',
            'audit_result.in' => '审核结果值无效',
            'audit_remark.required' => '请输入审核意见',
        ]);

        $software = Software::with('developer')->find($id);
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $software->update([
            'audit_status' => (int) $request->input('audit_result'),
            'audit_remark' => trim($request->input('audit_remark', '')),
            'audit_user_id' => auth()->id(),
            'audit_time' => now()->format('Y-m-d H:i:s'),
        ]);

        // 发送审核结果通知（仅当软件有关联开发者时；预加载 developer 避免懒加载）
        $developerUserId = $software->developer?->user_id;
        if ($software->developer_id > 0 && $developerUserId) {
            NotificationHelper::sendAuditResult(
                $developerUserId,
                $software->name,
                $software->slug,
                $request->input('audit_result') == 1,
                trim($request->input('audit_remark', ''))
            );
        }

        CacheService::clearSoftware($software->slug);

        return $this->apiSuccess(null, '审核完成');
    }

    /**
     * 切换软件状态
     */
    public function toggleStatus($id)
    {
        $software = Software::find($id);
        if (! $software) {
            return $this->apiError(40401, '软件不存在');
        }

        $software->update(['status' => $software->status ? 0 : 1]);

        CacheService::clearSoftware($software->slug);

        return $this->apiSuccess(null, '状态已更新');
    }

    /**
     * 上传图标
     */
    public function uploadIcon(Request $request)
    {
        $request->validate(['file' => 'required|image|max:2048']);
        $url = $this->handleUpload($request->file('file'), 'niuren.boxcode/software/icons', true);

        return $this->apiSuccess(['url' => $url]);
    }

    /**
     * 上传截图
     */
    public function uploadScreenshot(Request $request)
    {
        $request->validate(['file' => 'required|image|max:5120']);
        $url = $this->handleUpload($request->file('file'), 'niuren.boxcode/software/screenshots', true);

        return $this->apiSuccess(['url' => $url]);
    }

    /**
     * 上传软件文件
     */
    public function uploadFile(Request $request)
    {
        $request->validate(['file' => 'required|file|max:524288']);
        $file = $request->file('file');
        $url = $this->handleUpload($file, 'niuren.boxcode/files');

        // 文件已落盘，基于永久路径计算哈希
        $absPath = public_path(ltrim($url, '/'));
        $fileHash = hash_file('sha256', $absPath);

        // 先创建扫描记录（扫描中状态）
        $scanRecord = \App\Apps\NiurenBoxcode\Models\SecurityScan::create([
            'software_id'   => 0,
            'version_id'    => 0,
            'file_path'     => $url,
            'file_hash'     => $fileHash,
            'scan_engine'   => '',
            'scan_result'   => \App\Apps\NiurenBoxcode\Models\SecurityScan::RESULT_SCANNING,
            'positives'     => 0,
            'total_engines' => 0,
            'permalink'     => '',
            'message'       => '扫描任务已提交，正在处理中',
        ]);

        // 异步投递安全扫描任务
        \App\Apps\NiurenBoxcode\Jobs\ScanFileSecurity::dispatch(
            $absPath,
            $file->getClientOriginalName(),
            $scanRecord->id
        );

        return $this->apiSuccess([
            'url'     => $url,
            'name'    => $file->getClientOriginalName(),
            'size'    => $file->getSize(),
            'hash'    => $fileHash,
            'scan_id' => $scanRecord->id,
        ]);
    }

    /**
     * 校验并组装软件数据
     *
     * @param Request $request  请求对象
     * @param int     $ignoreId 编辑场景下需忽略唯一性校验的软件ID（新增传0）
     */
    protected function validateSoftware(Request $request, int $ignoreId = 0): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'slug' => [
                'required', 'string', 'max:200',
                Rule::unique('app_niuren_boxcode_software', 'slug')->ignore($ignoreId ?: null),
            ],
            'category_id' => [
                'required', 'integer',
                Rule::exists('app_niuren_boxcode_categories', 'id'),
            ],
            'platform' => 'required|string|in:pc,mobile,web,other',
            'developer_id' => 'nullable|integer',
            'icon' => 'nullable|string|max:500',
            'summary' => 'nullable|string|max:300',
            'description' => 'nullable|string',
            'has_source_code' => 'nullable|in:0,1',
            'open_source_license' => 'nullable|string|max:50',
            'dev_environment' => 'nullable|string|max:300',
            'compile_guide' => 'nullable|string',
            'source_usage_guide' => 'nullable|string',
            'disclaimer' => 'nullable|string',
            'website' => 'nullable|string|max:300',
            'demo_url' => 'nullable|string|max:300',
            'video_url' => 'nullable|string|max:300',
            'supported_languages' => 'nullable|string|max:100',
            'dev_language' => 'nullable|string|max:50',
            'status' => 'nullable|in:0,1',
            'is_featured' => 'nullable|in:0,1',
            'sort' => 'nullable|integer',
            'seo_title' => 'nullable|string|max:150',
            'seo_keywords' => 'nullable|string|max:300',
            'seo_description' => 'nullable|string|max:500',
        ]);

        return [
            'name' => trim($data['name']),
            'slug' => trim($data['slug']),
            'category_id' => (int) $data['category_id'],
            'platform_category_id' => 0,
            'platform' => $data['platform'],
            'developer_id' => (int) ($data['developer_id'] ?? 0),
            'icon' => $data['icon'] ?? '',
            'summary' => trim($data['summary'] ?? ''),
            'description' => $data['description'] ?? '',
            'has_source_code' => (int) ($data['has_source_code'] ?? 0),
            'open_source_license' => $data['open_source_license'] ?? '',
            'dev_environment' => $data['dev_environment'] ?? '',
            'compile_guide' => $data['compile_guide'] ?? '',
            'source_usage_guide' => $data['source_usage_guide'] ?? '',
            'disclaimer' => $data['disclaimer'] ?? '',
            'website' => $data['website'] ?? '',
            'demo_url' => $data['demo_url'] ?? '',
            'video_url' => $data['video_url'] ?? '',
            'supported_languages' => $data['supported_languages'] ?? '',
            'dev_language' => $data['dev_language'] ?? '',
            'status' => (int) ($data['status'] ?? 1),
            'is_featured' => (int) ($data['is_featured'] ?? 0),
            'sort' => (int) ($data['sort'] ?? 0),
            'seo_title' => $data['seo_title'] ?? '',
            'seo_keywords' => $data['seo_keywords'] ?? '',
            'seo_description' => $data['seo_description'] ?? '',
        ];
    }

    /**
     * 同步标签
     */
    protected function syncTags(int $softwareId, string $tagsStr): void
    {
        SoftwareTag::where('software_id', $softwareId)->delete();

        $tags = array_filter(array_map('trim', explode(',', $tagsStr)));
        if (empty($tags)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [];
        foreach ($tags as $tag) {
            if ($tag === '') {
                continue;
            }
            $rows[] = [
                'software_id' => $softwareId,
                'tag_name' => $tag,
                'tag_slug' => \Illuminate\Support\Str::slug($tag),
                'create_time' => $now,
            ];
        }

        // 批量插入，避免逐条 create 造成的 N+1 写入
        if (! empty($rows)) {
            SoftwareTag::insert($rows);
        }
    }

    /**
     * 同步截图
     */
    protected function syncScreenshots(int $softwareId, array $screenshots): void
    {
        SoftwareScreenshot::where('software_id', $softwareId)->delete();

        if (empty($screenshots)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [];
        foreach ($screenshots as $index => $item) {
            $url = is_array($item) ? ($item['url'] ?? $item['image_url'] ?? '') : (string) $item;
            if ($url === '') {
                continue;
            }
            $rows[] = [
                'software_id' => $softwareId,
                'image_url' => $url,
                'alt' => is_array($item) ? ($item['alt'] ?? '') : '',
                'sort' => $index,
                'create_time' => $now,
            ];
        }

        // 批量插入，避免逐条 create 造成的 N+1 写入
        if (! empty($rows)) {
            SoftwareScreenshot::insert($rows);
        }
    }

    /**
     * 获取默认审核状态（按配置决定）
     */
    protected function getDefaultAuditStatus(): int
    {
        $mode = config('apps.niuren.boxcode.software_audit_mode', 'manual');

        return match ($mode) {
            'auto' => 1,
            'post' => 1,
            default => 0,
        };
    }

    /**
     * 格式化文件大小
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * 处理文件上传
     */
    protected function handleUpload($file, string $subDir, bool $toWebP = false): string
    {
        $datePath = date('Y') . '/' . date('m') . '/' . date('d');
        $filename = date('Ymd_His') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $dir = public_path('uploads/' . $subDir . '/' . $datePath);
        if (! is_dir($dir)) { mkdir($dir, 0755, true);}
        $file->move($dir, $filename);
        $fullPath = $dir . '/' . $filename;

        // WebP 转换
        if ($toWebP && $file->getMimeType() && str_starts_with($file->getMimeType(), 'image/') && function_exists('imagewebp')) {
            $webpPath = $this->convertToWebP($fullPath);
            if ($webpPath) {
                @unlink($fullPath);
                $webpName = pathinfo($filename, PATHINFO_FILENAME) . '.webp';

                return '/uploads/' . $subDir . '/' . $datePath . '/' . $webpName;
            }
        }

        return '/uploads/' . $subDir . '/' . $datePath . '/' . $filename;
    }

    /**
     * 将图片转换为 WebP 格式（复用 DeveloperController 逻辑）
     */
    private function convertToWebP(string $imagePath): ?string
    {
        $info = @getimagesize($imagePath);
        if (! $info) return null;
        $mime = $info['mime'];
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($imagePath),
            'image/png'  => @imagecreatefrompng($imagePath),
            'image/gif'  => @imagecreatefromgif($imagePath),
            'image/webp' => @imagecreatefromwebp($imagePath),
            default      => null,
        };
        if (! $source) return null;
        $width = imagesx($source); $height = imagesy($source);
        $webp = imagecreatetruecolor($width, $height);
        if (in_array($mime, ['image/png', 'image/gif', 'image/webp'])) {
            imagealphablending($webp, false); imagesavealpha($webp, true);
            imagefilledrectangle($webp, 0, 0, $width, $height, imagecolorallocatealpha($webp, 0, 0, 0, 127));
        }
        imagecopy($webp, $source, 0, 0, 0, 0, $width, $height);
        $webpPath = dirname($imagePath) . '/' . pathinfo($imagePath, PATHINFO_FILENAME) . '.webp';
        $success = imagewebp($webp, $webpPath, 85);
        imagedestroy($source); imagedestroy($webp);
        return $success ? $webpPath : null;
    }
}