<?php

namespace App\Apps\NiurenBoxcode\Controllers\User;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Apps\NiurenBoxcode\Models\SoftwareScreenshot;
use App\Apps\NiurenBoxcode\Models\SoftwareTag;
use App\Apps\NiurenBoxcode\Models\SoftwareVersion;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * 盒码 · 开发者端控制器
 * 入驻开发者管理自有软件、版本、查看数据统计
 */
class DeveloperController extends Controller
{
    use ResponseTrait;
    /**
     * 获取当前登录用户的开发者记录，非开发者返回 403
     */
    private function getDeveloperOrFail(): Developer
    {
        $developer = Developer::where('user_id', auth()->id())->enabled()->first();
        if (! $developer) {
            abort(403, '仅入驻开发者可访问');
        }

        return $developer;
    }

    /**
     * 校验软件归属权（当前开发者 + 软件存在）
     */
    private function findOwnSoftware(int $id): Software
    {
        $developer = $this->getDeveloperOrFail();
        $software = Software::where('id', $id)->where('developer_id', $developer->id)->first();
        if (! $software) {
            abort(404, '软件不存在或无权操作');
        }

        return $software;
    }

    // ========== 数据面板 ==========

    /** 数据概览页 */
    public function dashboard(): View
    {
        $this->getDeveloperOrFail();

        return view('niuren.boxcode::User.Developer.dashboard');
    }

    /** 统计数据 API */
    public function stats(): JsonResponse
    {
        $dev = $this->getDeveloperOrFail();

        $softwareCount = Software::where('developer_id', $dev->id)->count();
        $publishedCount = Software::where('developer_id', $dev->id)->published()->count();
        $auditingCount = Software::where('developer_id', $dev->id)->pendingAudit()->count();
        $totalDownloads = Software::where('developer_id', $dev->id)->sum('download_count');
        $avgRating = round(Software::where('developer_id', $dev->id)->avg('rating_avg') ?? 0, 1);

        return $this->apiSuccess([
            'developer_name'     => $dev->name,
            'software_count'     => $softwareCount,
            'published_count'    => $publishedCount,
            'auditing_count'     => $auditingCount,
            'total_downloads'    => (int) $totalDownloads,
            'avg_rating'         => $avgRating,
        ]);
    }

    // ========== 软件管理 ==========

    /** 软件管理页 */
    public function softwareIndex(): View
    {
        $this->getDeveloperOrFail();

        return view('niuren.boxcode::User.Developer.software');
    }

    /** 软件列表 API */
    public function softwareList(Request $request): JsonResponse
    {
        $dev = $this->getDeveloperOrFail();

        $query = Software::with(['currentVersion'])->where('developer_id', $dev->id);

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('summary', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('audit_status') && $request->input('audit_status') !== '') {
            $query->where('audit_status', (int) $request->input('audit_status'));
        }

        if ($request->filled('status') && $request->input('status') !== '') {
            $query->where('status', (int) $request->input('status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 15));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id'              => $item->id,
                'name'            => $item->name,
                'slug'            => $item->slug,
                'icon'            => $item->icon,
                'platform'        => $item->platform,
                'audit_status'    => $item->audit_status,
                'status'          => $item->status,
                'has_source_code' => $item->has_source_code,
                'current_version' => $item->currentVersion?->version_no ?? '',
                'download_count'  => $item->download_count,
                'create_time'     => $item->create_time?->format('Y-m-d H:i:s'),
                'update_time'     => $item->update_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiPaginate($items, $list->total(), $list->currentPage(), $list->lastPage());
    }

    /** 新增软件页 */
    public function softwareCreate(): View
    {
        $this->getDeveloperOrFail();
        $categories = Category::enabled()->orderBy('sort')->get();

        return view('niuren.boxcode::User.Developer.software-form', [
            'software'   => null,
            'categories' => $categories,
        ]);
    }

    /** 编辑软件页 */
    public function softwareEdit($id): View
    {
        $software = $this->findOwnSoftware($id);
        $software->load(['screenshots', 'tags']);
        $categories = Category::enabled()->orderBy('sort')->get();

        return view('niuren.boxcode::User.Developer.software-form', compact('software', 'categories'));
    }

    /** 新增软件 API */
    public function softwareStore(Request $request): JsonResponse
    {
        $dev = $this->getDeveloperOrFail();
        $data = $this->validateSoftwareInput($request);
        $data['developer_id'] = $dev->id;
        $data['audit_status'] = $this->getDefaultAuditStatus();

        // 多表写入（软件 + 开发者计数 + 标签 + 截图）包裹事务，保证一致性
        $software = DB::transaction(function () use ($data, $dev, $request) {
            $software = Software::create($data);
            Developer::where('id', $dev->id)->increment('software_count');
            $this->syncTags($software->id, $request->input('tags', ''));
            $this->syncScreenshots($software->id, $request->input('screenshots', []));
            return $software;
        });

        return $this->apiSuccess(['id' => $software->id], '软件已提交，等待审核');
    }

    /** 软件详情 API */
    public function softwareShow($id): JsonResponse
    {
        $software = $this->findOwnSoftware($id);
        $software->load(['screenshots', 'tags', 'versions']);

        return $this->apiSuccess([
            'id'                  => $software->id,
            'name'                => $software->name,
            'slug'                => $software->slug,
            'category_id'         => $software->category_id,
            'platform'            => $software->platform,
            'icon'                => $software->icon,
            'summary'             => $software->summary,
            'description'         => $software->description,
            'has_source_code'     => $software->has_source_code,
            'open_source_license' => $software->open_source_license,
            'dev_environment'     => $software->dev_environment,
            'compile_guide'       => $software->compile_guide,
            'source_usage_guide'  => $software->source_usage_guide,
            'disclaimer'          => $software->disclaimer,
            'website'             => $software->website,
            'demo_url'            => $software->demo_url,
            'video_url'           => $software->video_url,
            'supported_languages' => $software->supported_languages,
            'dev_language'        => $software->dev_language,
            'status'              => $software->status,
            'audit_status'        => $software->audit_status,
            'audit_remark'        => $software->audit_remark,
            'screenshots'         => $software->screenshots->map(fn($s) => [
                'id' => $s->id, 'image_url' => $s->image_url, 'alt' => $s->alt,
            ]),
            'tags'                => $software->tags->pluck('tag_name')->implode(','),
            'versions'            => $software->versions->map(fn($v) => [
                'id'           => $v->id,
                'version_no'   => $v->version_no,
                'file_name'    => $v->file_name,
                'file_size'    => $v->file_size,
                'is_current'   => $v->is_current,
                'audit_status' => $v->audit_status,
                'status'       => $v->status,
            ]),
        ]);
    }

    /** 更新软件 API */
    public function softwareUpdate(Request $request, $id): JsonResponse
    {
        $software = $this->findOwnSoftware($id);
        $data = $this->validateSoftwareInput($request);

        // 多表写入（软件 + 标签 + 截图）包裹事务，保证一致性
        DB::transaction(function () use ($software, $data, $request) {
            $software->update($data);
            $this->syncTags($software->id, $request->input('tags', ''));
            $this->syncScreenshots($software->id, $request->input('screenshots', []));
        });

        return $this->apiSuccess(['id' => $software->id], '软件已更新');
    }

    /** 删除软件 API（软删除：标记 status=0） */
    public function softwareDestroy($id): JsonResponse
    {
        $software = $this->findOwnSoftware($id);
        $software->update(['status' => 0]);

        return $this->apiSuccess(null, '软件已下架');
    }

    /** 切换上架/下架状态 API */
    public function toggleStatus($id): JsonResponse
    {
        $software = $this->findOwnSoftware($id);
        $newStatus = $software->status === 1 ? 0 : 1;
        $software->update(['status' => $newStatus]);

        $msg = $newStatus === 1 ? '软件已上架' : '软件已下架';

        return $this->apiSuccess(['status' => $newStatus], $msg);
    }

    // ========== 版本管理 ==========

    /** 版本管理页 */
    public function versionIndex($softwareId): View
    {
        $software = $this->findOwnSoftware($softwareId);
        // 加载版本总数，供页面「共 N 个版本」展示，避免 versions_count 恒为空
        $software->loadCount('versions');

        return view('niuren.boxcode::User.Developer.versions', compact('software'));
    }

    /** 版本列表 API */
    public function versionList($softwareId, Request $request): JsonResponse
    {
        $this->findOwnSoftware($softwareId);

        $versions = SoftwareVersion::where('software_id', $softwareId)
            ->orderByDesc('id')
            ->paginate($request->integer('limit', 20));

        $items = $versions->getCollection()->map(function ($v) {
            return [
                'id'               => $v->id,
                'version_no'       => $v->version_no,
                'file_name'        => $v->file_name,
                'file_size'        => $v->file_size,
                'source_file_name' => $v->source_file_name,
                'source_file_size' => $v->source_file_size,
                'changelog'        => $v->changelog,
                'is_current'       => $v->is_current,
                'audit_status'     => $v->audit_status,
                'status'           => $v->status,
                'download_count'   => $v->download_count,
                'create_time'      => $v->create_time?->format('Y-m-d H:i:s'),
            ];
        });

        return $this->apiPaginate($items, $versions->total(), $versions->currentPage(), $versions->lastPage());
    }

    /** 新增版本 API */
    public function versionStore(Request $request, $softwareId): JsonResponse
    {
        $this->findOwnSoftware($softwareId);

        $validated = $request->validate([
            'version_no'        => 'required|string|max:50',
            'file_path'         => 'nullable|string|max:500',
            'file_name'         => 'nullable|string|max:300',
            'file_size'         => 'nullable|integer',
            'file_hash'         => 'nullable|string|max:128',
            'source_file_path'  => 'nullable|string|max:500',
            'source_file_name'  => 'nullable|string|max:300',
            'source_file_size'  => 'nullable|integer',
            'source_file_hash'  => 'nullable|string|max:128',
            'changelog'         => 'required|string|min:10|max:5000|regex:/^##\s+.+\n+###\s+(新增|修复|变更|优化)/m',
        ], [
            'changelog.regex' => '更新日志格式不正确，请以 ## 版本号 开头，使用 ### 新增/修复/变更/优化 分类',
        ]);

        // 多表写入（版本 + 关联安全扫描记录）包裹事务，保证一致性
        $version = DB::transaction(function () use ($softwareId, $validated) {
            $version = SoftwareVersion::create([
                'software_id'       => $softwareId,
                'version_no'        => $validated['version_no'],
                'file_path'         => $validated['file_path'] ?? '',
                'file_name'         => $validated['file_name'] ?? '',
                'file_size'         => $validated['file_size'] ?? 0,
                'file_hash'         => $validated['file_hash'] ?? '',
                'source_file_path'  => $validated['source_file_path'] ?? '',
                'source_file_name'  => $validated['source_file_name'] ?? '',
                'source_file_size'  => $validated['source_file_size'] ?? 0,
                'source_file_hash'  => $validated['source_file_hash'] ?? '',
                'changelog'         => $validated['changelog'] ?? '',
                'audit_status'      => $this->getDefaultAuditStatus(),
                'status'            => 1,
                'is_current'        => 0,
            ]);

            // 关联安全扫描记录
            if (! empty($validated['file_hash'])) {
                \App\Apps\NiurenBoxcode\Models\SecurityScan::where('file_hash', $validated['file_hash'])
                    ->where('software_id', 0)
                    ->update([
                        'software_id' => $softwareId,
                        'version_id'  => $version->id,
                    ]);
            }

            return $version;
        });

        // 通知收藏者软件更新（best-effort，置于事务外，失败不回滚主写入）
        $releasedVersionNo = $validated['version_no'];
        $software = $this->findOwnSoftware($softwareId);
        $favoriteUserIds = \App\Apps\NiurenBoxcode\Models\Favorite::where('software_id', $softwareId)
            ->pluck('user_id')->toArray();
        if (! empty($favoriteUserIds)) {
            \App\Apps\NiurenBoxcode\Helpers\NotificationHelper::sendUpdateReminder(
                $favoriteUserIds,
                $software->name,
                $software->slug,
                $releasedVersionNo
            );
        }

        return $this->apiSuccess(['id' => $version->id], '版本已提交，等待审核');
    }

    /** 更新版本 API */
    public function versionUpdate(Request $request, $softwareId, $versionId): JsonResponse
    {
        $this->findOwnSoftware($softwareId);

        $version = SoftwareVersion::where('id', $versionId)->where('software_id', $softwareId)->first();
        if (! $version) {
            return $this->apiError(40401, '版本不存在');
        }

        $validated = $request->validate([
            'version_no'        => 'nullable|string|max:50',
            'file_path'         => 'nullable|string|max:500',
            'file_name'         => 'nullable|string|max:300',
            'file_size'         => 'nullable|integer',
            'file_hash'         => 'nullable|string|max:128',
            'source_file_path'  => 'nullable|string|max:500',
            'source_file_name'  => 'nullable|string|max:300',
            'source_file_size'  => 'nullable|integer',
            'source_file_hash'  => 'nullable|string|max:128',
            'changelog'         => 'nullable|string|max:5000|regex:/^##\s+.+\n+###\s+(新增|修复|变更|优化)/m',
        ], [
            'changelog.regex' => '更新日志格式不正确，请以 ## 版本号 开头，使用 ### 新增/修复/变更/优化 分类',
        ]);

        $version->update(array_filter($validated, fn($v) => $v !== null));

        return $this->apiSuccess(['id' => $version->id], '版本已更新');
    }

    /** 删除版本 API */
    public function versionDestroy($softwareId, $versionId): JsonResponse
    {
        $this->findOwnSoftware($softwareId);

        $version = SoftwareVersion::where('id', $versionId)->where('software_id', $softwareId)->first();
        if (! $version) {
            return $this->apiError(40401, '版本不存在');
        }

        if ($version->is_current) {
            return $this->apiError(42201, '当前版本不可删除，请先设置其他版本为当前版本');
        }

        $version->delete();

        return $this->apiSuccess(null, '版本已删除');
    }

    // ========== 文件上传 ==========

    /** 上传图标 */
    public function uploadIcon(Request $request): JsonResponse
    {
        $this->getDeveloperOrFail();
        $request->validate(['file' => 'required|image|max:2048']);
        $url = $this->handleUpload($request->file('file'), 'niuren.boxcode/software/icons', true);

        return $this->apiSuccess(['url' => $url]);
    }

    /** 上传截图 */
    public function uploadScreenshot(Request $request): JsonResponse
    {
        $this->getDeveloperOrFail();
        $request->validate(['file' => 'required|image|max:5120']);
        $url = $this->handleUpload($request->file('file'), 'niuren.boxcode/software/screenshots', true);

        return $this->apiSuccess(['url' => $url]);
    }

    /** 上传软件文件 */
    public function uploadFile(Request $request): JsonResponse
    {
        $this->getDeveloperOrFail();
        $request->validate(['file' => 'required|file|max:524288']);
        $file = $request->file('file');
        $fileType = $request->input('file_type', 'file');

        // 源码包规范校验
        if ($fileType === 'source') {
            $validationErrors = $this->validateSourcePackage($file);
            if (! empty($validationErrors)) {
                return $this->apiError(40906, implode('；', $validationErrors));
            }
        }

        $url = $this->handleUpload($file, 'niuren.boxcode/files');

        // 文件已落盘，基于永久路径计算哈希
        $absPath = public_path(ltrim($url, '/'));
        $fileHash = hash_file('sha256', $absPath);

        // 安全扫描（仅成品文件扫描，源码包使用 Semgrep/CodeQL，暂不在此处实现）
        $scanId = null;
        if ($fileType !== 'source') {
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

            $scanId = $scanRecord->id;
        }

        return $this->apiSuccess([
            'url'     => $url,
            'name'    => $file->getClientOriginalName(),
            'size'    => $file->getSize(),
            'hash'    => $fileHash,
            'scan_id' => $scanId,
        ]);
    }

    /**
     * 源码包规范校验：检测必要文件是否存在，排除编译产物
     * @return string[] 校验错误信息，空数组表示通过
     */
    protected function validateSourcePackage($file): array
    {
        $errors = [];
        $ext = strtolower($file->getClientOriginalExtension());

        // 仅校验 ZIP 格式的源码包
        $allowedExts = ['zip', 'tar', 'gz', 'bz2', '7z', 'rar'];
        if (! in_array($ext, $allowedExts)) {
            return $errors; // 非归档格式跳过校验
        }

        if (! class_exists('ZipArchive')) {
            return $errors; // ZipArchive 扩展不可用时跳过
        }

        $zip = new \ZipArchive();
        $openResult = $zip->open($file->getRealPath());
        if ($openResult !== true) {
            return $errors; // 无法打开则跳过校验
        }

        // 收集所有文件名（转为小写便于匹配）
        $fileNames = [];
        $dirNames = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $lower = strtolower($name);
            $fileNames[] = $lower;
            // 提取顶层目录名
            $parts = explode('/', rtrim($name, '/'));
            if (count($parts) > 0 && $parts[0] !== '') {
                $dirNames[] = strtolower($parts[0]);
            }
        }
        $zip->close();

        // 一、检测必要文件
        $requiredChecks = [
            'README.md / README' => fn($files) => $this->matchAny($files, ['readme.md', 'readme', 'readme.txt', 'readme.rst']),
            '开源许可文件（LICENSE）' => fn($files) => $this->matchAny($files, ['license', 'license.md', 'license.txt', 'copying']),
            '依赖清单文件' => fn($files) => $this->matchAny($files, [
                'package.json', 'composer.json', 'go.mod', 'requirements.txt',
                'pyproject.toml', 'setup.py', 'pom.xml', 'build.gradle', 'build.gradle.kts',
                'cargo.toml', 'gemfile', 'mix.exs', 'cmakelists.txt',
            ]),
        ];

        foreach ($requiredChecks as $label => $check) {
            if (! $check($fileNames)) {
                $errors[] = "缺少{$label}";
            }
        }

        // 二、检测禁止的编译产物/依赖目录
        $forbiddenDirs = ['node_modules', 'vendor', 'dist', 'build', 'target', '__pycache__', '.git', '.svn', 'obj', '.idea', '.vscode'];
        foreach ($forbiddenDirs as $dir) {
            if (in_array($dir, $dirNames)) {
                $errors[] = "包含编译产物或依赖目录：{$dir}/";
                break; // 只报告一次
            }
        }

        // 三、检测禁止的二进制/编译文件
        $forbiddenExts = ['.exe', '.dll', '.so', '.dylib', '.pyc', '.pyo', '.class', '.o', '.a', '.lib', '.jar', '.war', '.ear'];
        foreach ($fileNames as $fname) {
            foreach ($forbiddenExts as $badExt) {
                if (substr($fname, -strlen($badExt)) === $badExt) {
                    $errors[] = "包含编译产物：{$badExt} 文件";
                    break 2; // 跳出双层循环
                }
            }
        }

        return $errors;
    }

    /**
     * 检查文件列表中是否存在匹配指定模式的文件
     */
    private function matchAny(array $fileNames, array $patterns): bool
    {
        foreach ($fileNames as $fname) {
            // 去除根目录前缀（如 project-name/readme.md → readme.md）
            $baseName = strpos($fname, '/') !== false ? substr($fname, strpos($fname, '/') + 1) : $fname;
            foreach ($patterns as $pattern) {
                if ($baseName === $pattern || strpos($fname, $pattern) !== false) {
                    return true;
                }
            }
        }

        return false;
    }

    // ========== 受保护方法 ==========

    /**
     * 软件开发端提交字段校验（不含 admin 专属字段）
     */
    protected function validateSoftwareInput(Request $request): array
    {
        $data = $request->validate([
            'name'                => 'required|string|max:150',
            'slug'                => 'required|string|max:200',
            'category_id'         => 'required|integer',
            'platform'            => 'required|string|in:pc,mobile,web,other',
            'icon'                => 'nullable|string|max:500',
            'summary'             => 'nullable|string|max:300',
            'description'         => 'nullable|string',
            'has_source_code'     => 'nullable|in:0,1',
            'open_source_license' => 'nullable|string|max:50',
            'dev_environment'     => 'nullable|string|max:300',
            'compile_guide'       => 'nullable|string',
            'source_usage_guide'  => 'nullable|string',
            'disclaimer'          => 'nullable|string',
            'website'             => 'nullable|string|max:300',
            'demo_url'            => 'nullable|string|max:300',
            'video_url'           => 'nullable|string|max:300',
            'supported_languages' => 'nullable|string|max:100',
            'dev_language'        => 'nullable|string|max:50',
            'status'              => 'nullable|in:0,1',
        ]);

        return [
            'name'                => trim($data['name']),
            'slug'                => trim($data['slug']),
            'category_id'         => (int) $data['category_id'],
            'platform_category_id' => 0,
            'platform'            => $data['platform'],
            'icon'                => $data['icon'] ?? '',
            'summary'             => trim($data['summary'] ?? ''),
            'description'         => $data['description'] ?? '',
            'has_source_code'     => (int) ($data['has_source_code'] ?? 0),
            'open_source_license' => $data['open_source_license'] ?? '',
            'dev_environment'     => $data['dev_environment'] ?? '',
            'compile_guide'       => $data['compile_guide'] ?? '',
            'source_usage_guide'  => $data['source_usage_guide'] ?? '',
            'disclaimer'          => $data['disclaimer'] ?? '',
            'website'             => $data['website'] ?? '',
            'demo_url'            => $data['demo_url'] ?? '',
            'video_url'           => $data['video_url'] ?? '',
            'supported_languages' => $data['supported_languages'] ?? '',
            'dev_language'        => $data['dev_language'] ?? '',
            'status'              => (int) ($data['status'] ?? 1),
            'is_featured'         => 0,
            'sort'                => 0,
        ];
    }

    /** 同步标签 */
    protected function syncTags(int $softwareId, string $tagsStr): void
    {
        SoftwareTag::where('software_id', $softwareId)->delete();
        $tags = array_filter(array_map('trim', explode(',', $tagsStr)));
        if (empty($tags)) {
            return;
        }
        $now = now()->format('Y-m-d H:i:s');
        $rows = [];
        foreach ($tags as $tag) {
            if ($tag === '') {
                continue;
            }
            $rows[] = [
                'software_id' => $softwareId,
                'tag_name'    => $tag,
                'create_time' => $now,
            ];
        }
        if (! empty($rows)) {
            SoftwareTag::insert($rows);
        }
    }

    /** 同步截图 */
    protected function syncScreenshots(int $softwareId, array $screenshots): void
    {
        SoftwareScreenshot::where('software_id', $softwareId)->delete();
        if (empty($screenshots)) {
            return;
        }
        $now = now()->format('Y-m-d H:i:s');
        $rows = [];
        foreach ($screenshots as $index => $item) {
            $url = is_array($item) ? ($item['url'] ?? $item['image_url'] ?? '') : (string) $item;
            if ($url === '') {
                continue;
            }
            $rows[] = [
                'software_id' => $softwareId,
                'image_url'   => $url,
                'sort'        => $index + 1,
                'create_time' => $now,
            ];
        }
        if (! empty($rows)) {
            SoftwareScreenshot::insert($rows);
        }
    }

    /** 获取默认审核状态 */
    protected function getDefaultAuditStatus(): int
    {
        $mode = config('apps.niuren.boxcode.software_audit_mode', 'manual');

        return match ($mode) {
            'auto' => 1,
            'post' => 1,
            default => 0,
        };
    }

    /** 文件上传处理 */
    protected function handleUpload($file, string $dir, bool $toWebP = false): string
    {
        $path = $file->store($dir, 'public');
        $fullPath = storage_path('app/public/' . $path);

        // WebP 转换（仅用于图片上传）
        if ($toWebP && $file->getMimeType() && str_starts_with($file->getMimeType(), 'image/') && function_exists('imagewebp')) {
            $webpPath = $this->convertToWebP($fullPath);
            if ($webpPath) {
                // 删除原始文件，返回 WebP 路径
                @unlink($fullPath);
                $webpRelPath = str_replace(['\\', storage_path('app/public/')], ['/', ''], $webpPath);

                return '/storage/' . $webpRelPath;
            }
        }

        return '/storage/' . $path;
    }

    /**
     * 将图片转换为 WebP 格式
     * @return string|null 转换后的完整路径，失败返回 null
     */
    private function convertToWebP(string $imagePath): ?string
    {
        $info = @getimagesize($imagePath);
        if (! $info) {
            return null;
        }

        $mime = $info['mime'];
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($imagePath),
            'image/png'  => @imagecreatefrompng($imagePath),
            'image/gif'  => @imagecreatefromgif($imagePath),
            'image/webp' => @imagecreatefromwebp($imagePath),
            default      => null,
        };

        if (! $source) {
            return null;
        }

        // 保持透明度（PNG/GIF/WebP）
        $width = imagesx($source);
        $height = imagesy($source);
        $webp = imagecreatetruecolor($width, $height);

        if (in_array($mime, ['image/png', 'image/gif', 'image/webp'])) {
            imagealphablending($webp, false);
            imagesavealpha($webp, true);
            $transparent = imagecolorallocatealpha($webp, 0, 0, 0, 127);
            imagefilledrectangle($webp, 0, 0, $width, $height, $transparent);
        }

        imagecopy($webp, $source, 0, 0, 0, 0, $width, $height);

        $webpPath = dirname($imagePath) . '/' . pathinfo($imagePath, PATHINFO_FILENAME) . '.webp';
        $success = imagewebp($webp, $webpPath, 85);

        imagedestroy($source);
        imagedestroy($webp);

        return $success ? $webpPath : null;
    }
}