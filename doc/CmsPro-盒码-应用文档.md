# 盒码（niuren.boxcode）

全平台软件分发系统，支持 PC端、移动端、Web类等全平台软件成品与源码的收录、分类、搜索与下载，提供开发者入驻、版本管理、审核机制等完整功能。

## 功能特性

- 软件管理：软件收录、多版本管理、多平台分类、截图展示、标签系统
- 分类管理：无限级分类树、拖拽排序
- 开发者中心：开发者入驻申请、审核流程、独立管理后台
- 版本控制：软件版本历史记录、文件管理
- 审核机制：人工审核/先发后审/免审直发三种模式可切换
- 举报系统：用户举报-管理员处理-申诉复核完整闭环
- 友链管理：友情链接的新增、编辑、删除与排序
- 用户互动：软件收藏、评分评论、下载统计
- 配置管理：多组应用级配置项，通过后台「盒码设置」菜单可视化维护（复用框架 AppManagerService 读写 config_items）

## 技术架构

### 表结构概览（17张表）

| 表名 | 说明 |
|------|------|
| app_niuren_boxcode_categories | 软件分类表 |
| app_niuren_boxcode_software | 软件主表 |
| app_niuren_boxcode_software_versions | 软件版本表 |
| app_niuren_boxcode_software_screenshots | 软件截图表 |
| app_niuren_boxcode_software_tags | 软件标签关联表 |
| app_niuren_boxcode_developers | 开发者表 |
| app_niuren_boxcode_developer_applications | 开发者入驻申请表 |
| app_niuren_boxcode_reports | 举报表 |
| app_niuren_boxcode_report_appeals | 申诉表 |
| app_niuren_boxcode_friend_links | 友链表 |
| app_niuren_boxcode_favorites | 收藏表 |
| app_niuren_boxcode_ratings | 评分表 |
| app_niuren_boxcode_comments | 评论表 |
| app_niuren_boxcode_download_logs | 下载日志表 |
| app_niuren_boxcode_notifications | 站内通知表 |
| app_niuren_boxcode_notification_prefs | 通知偏好表 |
| app_niuren_boxcode_security_scans | 文件安全扫描记录表 |

> 迁移文件共 18 个，其中 `000018_alter_developer_id_card_field` 为字段调整（非新建表），故业务表合计 17 张。

### 核心技术

- 框架：Laravel + CMSPRO v5
- 前端：Layui + Pear Admin
- 数据库：MySQL，通过 Migration 管理表结构

## 安装说明

1. 将应用目录 `app/Apps/NiurenBoxcode` 放置于项目 `app/Apps/` 目录下
2. 在后台「应用管理」中启用「盒码」应用
3. 系统自动执行数据库迁移，创建17张业务表
4. 配置权限：在角色管理中为管理员分配盒码相关权限
5. 执行 `php artisan storage:link` 创建 `public/storage` 符号链接，否则软件安装包/源码下载会 404（详见「文件存储口径」）
6. 前台入口为 `http://{站点域名}/niuren/boxcode`（默认 `path` 访问模式），可在「盒码设置 → 访问设置」中切换为子域名模式
7. 如需联调用演示数据，执行 `php artisan boxcode:seed`（详见「演示数据填充」章节）

## 配置说明

配置文件位于 `Config/boxcode.php`，支持通过后台「系统配置」面板可视化修改。

### 访问设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| access_mode | 前台访问模式（path=路径前缀 / domain=子域名绑定） | path |
| access_domain | 绑定域名（domain 模式生效，多个用英文逗号分隔） | - |
| access_path | 路径前缀（path 模式生效，不含首尾斜杠） | niuren/boxcode |

> 仅**前台页面路由**受访问模式影响，由 `ServiceProvider::registerHomeRoutes()` 动态注册；后台（`admin/niuren/boxcode`）、用户中心（`user/niuren/boxcode`）与三组 API 前缀均固定。domain 模式下未配置域名时不注册前台路由，`boxcode_home_base()` 回退 path 模式。

### 基础设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| site_name | 站点名称 | 盒码 |
| site_slogan | 站点标语 | 全平台软件分发平台 |
| site_description | 站点描述（SEO Meta Description） | - |
| enable_source_code | 是否启用源码分发 | 是 |
| software_audit_mode | 软件审核模式（manual/post/auto） | manual |
| old_version_keep | 旧版本保留数量 | 10 |

### 上传设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| max_file_size | 单文件最大大小（MB） | 500 |
| allowed_extensions | 允许的文件扩展名（逗号分隔） | zip,tar.gz,7z,apk,ipa,exe,msi,dmg,deb,rpm |
| download_link_expire | 下载签名链接有效期（分钟） | 30 |
| download_rate_limit_enabled | 是否启用下载频率限制 | 是 |
| download_rate_limit_per_minute | 单 IP 每分钟最大下载次数 | 10 |
| download_rate_limit_per_hour | 单 IP 每小时最大下载次数 | 60 |
| upload_dir_software | 软件图标/截图上传子目录 | niuren.boxcode/software |
| upload_dir_files | 软件安装包/源码上传子目录 | niuren.boxcode/files |

### SEO 设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| seo_title_format | Title 标签格式（支持变量占位） | {软件名称} {版本号} 下载 - {适配平台} - 盒码 |
| enable_sitemap | 是否启用 Sitemap | 是 |
| enable_canonical | 是否启用 Canonical 标签 | 是 |

### 安全扫描设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| virustotal_api_key | VirusTotal API Key（留空则不启用该引擎） | - |
| clamav_socket | ClamAV Unix Socket 路径（留空则不走 Socket 连接） | - |
| clamav_host | ClamAV TCP 主机（与 clamav_socket 均留空则不启用该引擎） | - |
| clamav_port | ClamAV TCP 端口 | 3310 |

### 分页设置

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| admin_page_size | 后台列表每页条数 | 20 |
| home_page_size | 前台列表每页条数 | 12 |

> `upload_dir_software` / `upload_dir_files` 在 `Config/boxcode.php` 中归入「附件上传路径配置」组，在 manifest 中并入「上传设置」组展示。其中 `upload_dir_files` 决定软件安装包/源码的落盘目录，详见「文件存储口径」。

## 权限说明

| 权限标识 | 说明 |
|----------|------|
| niuren.boxcode.manage | 盒码应用管理（总权限） |
| niuren.boxcode.software.manage | 软件管理 |
| niuren.boxcode.software.audit | 软件审核 |
| niuren.boxcode.category.manage | 分类管理 |
| niuren.boxcode.developer.manage | 开发者管理 |
| niuren.boxcode.report.manage | 举报管理 |
| niuren.boxcode.friendlink.manage | 友链管理 |

> **权限校验机制**：框架未绑定 Gate，内置 `can:` 中间件对所有用户（含超管）均返回 403，无法直接使用。应用改用自有中间件 `Middleware/CheckAppPermission.php`（别名 `niuren.boxcode.permission`）校验 manifest 声明的权限码：超级管理员自动放行；普通管理员按角色权限判定，无权限时 API 请求返回 JSON（错误码 `40101`），页面请求返回 403。所有后台页面与 API 路由均挂载对应权限码，实现细粒度访问控制。

## 路由说明

### 后台页面路由（`/admin/niuren/boxcode/`）

> 所有后台路由统一挂载中间件组 `web, auth:admin, permission:admin`，并在各路由上追加 `niuren.boxcode.permission:权限码` 做细粒度校验。下表「权限码」列即为追加的应用权限码。

| 路径 | 说明 | 权限码 |
|------|------|--------|
| / | 仪表盘 | niuren.boxcode.manage |
| /software | 软件列表 | niuren.boxcode.software.manage |
| /software/create | 新增软件 | niuren.boxcode.software.manage |
| /software/{id}/edit | 编辑软件 | niuren.boxcode.software.manage |
| /software/{id}/versions | 版本管理 | niuren.boxcode.software.manage |
| /software/{id}/audit | 软件审核 | niuren.boxcode.software.audit |
| /category | 分类管理 | niuren.boxcode.category.manage |
| /category/create | 新增分类 | niuren.boxcode.category.manage |
| /category/{id}/edit | 编辑分类 | niuren.boxcode.category.manage |
| /developer | 开发者列表 | niuren.boxcode.developer.manage |
| /developer/{id} | 开发者详情 | niuren.boxcode.developer.manage |
| /developer-applications | 入驻申请 | niuren.boxcode.developer.manage |
| /report | 举报列表 | niuren.boxcode.report.manage |
| /report/{id} | 举报详情 | niuren.boxcode.report.manage |
| /friend-link | 友链列表 | niuren.boxcode.friendlink.manage |
| /friend-link/create | 新增友链 | niuren.boxcode.friendlink.manage |
| /friend-link/{id}/edit | 编辑友链 | niuren.boxcode.friendlink.manage |
| /settings | 盒码设置（应用级配置管理） | niuren.boxcode.manage |

### 后台 API 路由（`/api/admin/niuren/boxcode/v1/`）

数据接口，返回 JSON 格式响应（结构 `code/msg/count/data/timestamp`），与页面路由共用同一中间件组，并按业务模块挂载相同的 `niuren.boxcode.permission:权限码`。其中盒码设置保存接口 `PUT /settings`（权限码 `niuren.boxcode.manage`）接收 `config[配置码]=值` 映射，交由 `SettingsController::save()` 调用框架 `AppManagerService::saveAppConfig()` 按应用分组作用域更新 config_items。

### 用户端页面路由（`/{access_path}/user/`，domain 模式为 `绑定域名/user/`）

面向已登录前台用户（收藏、评论、通知、开发者入驻与开发者中心），由 `Routes/user.php` 定义，归属盒码前台访问模式：

- **path 模式**：注册在 `/{access_path}/user` 前缀下，如 `/niuren/boxcode/user/favorites`；
- **domain 模式**：注册在绑定子域名的 `/user` 前缀下。

路由组中间件为 `web, niuren.boxcode.user.auth, front_user_status`。其中应用级中间件 `Middleware/EnsureUserAuthenticated.php`（别名 `niuren.boxcode.user.auth`）负责未登录跳转：因框架 `bootstrap/app.php` 的全局异常处理只对 `user` / `boxcode` 开头的请求路径跳转前台登录页，用户端页面路径不以二者开头，若依赖全局机制会误跳后台登录页，故中间件内主动 `redirect()->guest(route('user.login'))`，登录成功后经 `redirect()->intended()` 回跳原页面。路由组统一声明 `Route::name('niuren.boxcode.user.')`，组内路由名**禁止重复书写 `user.` 前缀**（如写作 `user.favorites` 会拼接成 `niuren.boxcode.user.user.favorites`）。

### 用户端 API 路由（`/api/user/niuren/boxcode/v1/`）

页面数据接口，由 `Routes/user-api.php` 定义，挂载 `web, auth:web, front_user_status`。该前缀**固定不变**（框架 CSRF 豁免列表覆盖 `api/user/*`），不受访问模式影响，前端 `apiBase` 始终写死该前缀。

### 前台页面路由（`/{access_path}` 或绑定域名）

供终端用户访问的软件展示、分类、平台、标签、搜索、详情、下载及法律条款页面，由 `Routes/home.php` 定义。默认 `path` 模式下前缀为 `niuren/boxcode`，即前台入口为 `http://{站点域名}/niuren/boxcode`（**不是**站点根路径）。

路由组统一声明 `Route::name('niuren.boxcode.home.')`，故组内路由名**禁止重复书写该前缀**（否则 Laravel 拼接后得到 `niuren.boxcode.home.niuren.boxcode.xxx`，`route()` / `URL::signedRoute()` 调用旧名会抛 `RouteNotFoundException`）。

| 约束 | 说明 |
|------|------|
| 下载路由 `/download/file/{versionId}` | `whereNumber('versionId')` 约束为数字，防止非法参数触发类型错误；路由名为 `download.file`（组内不写前缀） |
| 法律条款路由 `/legal/{terms,privacy,license,disclaimer,dmca}` | 5 条路由共用 `IndexController::legalPage(string $page)`。路径中无 `{page}` 参数时 Laravel **不会**用方法签名默认值补参，须逐条 `->defaults('page', 'xxx')`，否则抛 `ArgumentCountError`（500） |

> 视图中的所有前台链接必须经 `boxcode_url()` 生成、当前项高亮必须经 `boxcode_is_active()` 判断，禁止硬编码根路径或使用 `request()->is()` / `segment()`，否则 path 模式下全部失效（详见「辅助函数」章节）。

### 前台 API 路由（`/api/niuren/boxcode/v1/`）

由 `Routes/home-api.php` 定义，供前端调用公开数据接口，带有频率限制（`throttle:60,1`，60 次/分钟），返回分页结构 `code/data/total/current_page/last_page/timestamp`。

## 目录结构

```
app/Apps/NiurenBoxcode/
├── Config/
│   └── boxcode.php              # 应用配置文件（基础/访问/上传/安全扫描/SEO/分页/附件路径 七组）
├── Console/
│   └── SeedCommand.php          # 演示数据填充命令（boxcode:seed，详见「演示数据填充」章节）
├── Controllers/
│   ├── Admin/                   # 后台控制器（8个）
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   ├── DeveloperController.php
│   │   ├── FriendLinkController.php
│   │   ├── ReportController.php
│   │   ├── SettingsController.php
│   │   ├── SoftwareController.php
│   │   └── UsersController.php
│   ├── Home/                    # 前台控制器（4个）
│   │   ├── DeveloperController.php
│   │   ├── IndexController.php
│   │   ├── SearchController.php
│   │   └── SoftwareController.php
│   └── User/                    # 用户中心控制器（3个）
│       ├── DeveloperController.php
│       ├── NotificationController.php
│       └── UserController.php
├── Helpers/                     # 辅助类与函数
│   ├── NotificationHelper.php   # 通知发送辅助
│   ├── ResponseTrait.php        # 统一 JSON 响应（apiSuccess/apiError/apiTable/apiPaginate）
│   ├── SecurityScanHelper.php   # 文件安全扫描辅助
│   └── functions.php            # 全局函数（formatFileSize / boxcode_home_base / boxcode_url / boxcode_is_active）
├── Jobs/                        # 队列任务
│   ├── ScanFileSecurity.php     # 文件安全扫描
│   └── SendEmailNotification.php# 邮件通知发送
├── Mail/
│   └── NotificationMail.php     # 通知邮件
├── Middleware/
│   └── CheckAppPermission.php   # 应用级权限中间件（别名 niuren.boxcode.permission）
├── Migrations/                  # 数据库迁移文件（18个，含1个字段调整）
├── Models/                      # 数据模型（17个）
├── Routes/                      # 路由文件（6个）
│   ├── admin.php                # 后台页面路由
│   ├── admin-api.php            # 后台 API 路由
│   ├── home.php                 # 前台页面路由
│   ├── home-api.php             # 前台 API 路由
│   ├── user.php                 # 用户中心页面路由
│   └── user-api.php             # 用户中心 API 路由
├── Services/                    # 领域服务
│   ├── CacheService.php         # 缓存服务
│   └── SearchService.php        # 搜索服务
├── Tests/                       # 应用测试（详见「测试」章节）
│   ├── BoxcodeTestCase.php      # 测试抽象基类
│   └── Feature/
│       ├── ApiTest.php          # 后台 API 与权限测试
│       ├── BasicTest.php        # 前台 API 与路由约束测试
│       └── SettingsTest.php     # 盒码设置认证/权限/页面渲染测试
├── Views/
│   ├── Admin/                   # 后台视图（category/dashboard/developer/friend_link/report/settings/software/user）
│   ├── Home/                    # 前台视图（首页/分类/平台/标签/搜索/详情/开发者/法律条款）
│   ├── Mail/                    # 邮件视图
│   └── User/                    # 用户中心视图（开发者中心/收藏/评论/通知/入驻申请）
├── doc/
│   ├── CmsPro-盒码-应用文档.md   # 应用文档（本文件）
│   ├── 特性清单.md               # 全量功能特性清单（按模块分 76 项）
│   ├── 使用指南.md               # 安装/配置/日常操作/演示数据/常见问题
│   └── 扩展指南.md               # 路由/数据库/配置/事件钩子/视图扩展
├── .exportignore                # 导出忽略清单
├── .gitignore                   # Git 忽略清单
├── icon.svg                     # 应用图标
├── Install.php                  # 安装脚本
├── ServiceProvider.php          # 服务提供者
└── manifest.json                # 应用清单（含权限码声明）
```

## 辅助函数

`Helpers/functions.php` 由 `ServiceProvider::loadHelpers()` 以 `require_once` 加载（先例参照 `app/Apps/CmsproForum/helpers.php`），所有函数均以 `function_exists` 包裹防重复声明。

| 函数 | 用途 |
|------|------|
| `formatFileSize(int $bytes): string` | 字节数格式化为可读字符串，如 `2.5 MB` |
| `boxcode_home_base(): string` | 计算前台基础地址。domain 模式返回含协议的完整域名（未配置域名时回退 path 模式）；path 模式返回 `/{access_path}` |
| `boxcode_url(string $path = ''): string` | 生成前台与用户端页面链接（含 `/user/favorites` 等用户端路径），自动适配 path / domain 两种模式；传空串返回首页地址 |
| `boxcode_is_active(string $path, bool $exact = false): bool` | 判断当前请求是否命中指定前台路径，先剥离访问前缀再比对；`$exact=false`（默认）时命中自身或其子路径 |

**使用约束**

- `boxcode_url()` 用于**前台页面与用户端页面路由**。静态资源用 `asset()`；后台管理与三组 API 的前缀固定，不受访问模式影响，保持原样书写。
- 前台视图**禁止**硬编码 `url('/software/xxx')`、`href="/pc"` 这类根路径。默认 path 模式下它们会落到站点根路径命中 404，而框架对 HTML 请求的 404 仍返回 **200 状态码**（软 404，响应体为 `errors.404` 视图），仅凭状态码排查极易误判为「页面正常」。
- 当前项高亮**禁止**使用 `request()->is('pc*')` 或 `request()->segment()`。path 模式下实际请求路径是 `niuren/boxcode/pc`，这类写法永远匹配不上，统一改用 `boxcode_is_active()`。

## 文件存储口径

软件安装包/源码经 `Controllers/User/DeveloperController::handleUpload()` 落盘：

```php
$path = $file->store($dir, 'public');   // 物理位置 storage/app/public/{$dir}/...
return '/storage/' . $path;             // 数据库存带 /storage/ 前缀的相对路径
```

下载时 `Controllers/Home/SoftwareController::downloadFile()` 用 `public_path(ltrim($filePath, '/'))` 还原绝对路径，**依赖 `public/storage` 符号链接**指向 `storage/app/public`。

| 要点 | 说明 |
|------|------|
| 落库格式 | 必须带 `/storage/` 前缀，与 `handleUpload()` 返回值一致；写成 `niuren.boxcode/files/xxx.zip` 会导致下载 404 |
| 符号链接 | 首次部署须执行 `php artisan storage:link`；`boxcode:seed` 会检测该链接，缺失时输出告警 |
| 校验项 | 依次校验签名有效性（401）、版本已发布（404）、旧版本保留策略（410）、`file_path` 非空（404）、`file_exists`（404）。**不校验** `file_size` / `file_hash` |
| 计数副作用 | 校验通过后在 `DB::transaction` 内写下载日志并自增软件与版本的下载计数；计数失败仅记 warning 日志，不阻塞文件输出 |

## 测试

应用测试位于 `Tests/`，使用 SQLite 内存库 + `RefreshDatabase`。由于应用在测试环境中未安装到 `apps` 表，路由/中间件/视图命名空间不会自动注册，故由抽象基类 `BoxcodeTestCase` 统一引导：

- `afterRefreshingDatabase()`：执行应用 `Migrations/` 迁移建表；
- `registerMiddlewareAlias()`：注册 `niuren.boxcode.permission` → `CheckAppPermission`；
- `registerRoutes()`：手动注册后台页面/API、前台页面/API 四组路由；
- `registerViews()`：注册 `niuren.boxcode` 视图命名空间；
- `actingAsSuperAdmin()` / `actingAsPlainAdmin()`：分别构造超级管理员与无盒码权限的普通管理员。

现有测试用例：

| 文件 | 用例 | 验证点 |
|------|------|--------|
| `Feature/ApiTest.php` | 后台软件列表未认证返回 401 | 认证拦截 |
| | 超管访问后台软件列表返回 200 | apiTable 结构 `code/msg/count/data/timestamp` |
| | 无权限管理员访问后台软件列表返回 403 | 权限中间件拦截，错误码 `40101` |
| `Feature/BasicTest.php` | 前台软件列表返回分页结构 | apiPaginate 结构 `code/data/total/current_page/last_page/timestamp` |
| | 下载路由非法版本 ID 返回 404 | `whereNumber` 约束生效 |
| | 前台页面渲染包含 cookie-consent 局部视图 | C7 回归：`niuren.boxcode` 命名空间局部视图正确解析（`/pc`、`/tag/laravel`、`/search` 均返回 200 且含 `id="cookieConsent"`） |
| `Feature/SettingsTest.php` | 保存设置接口未认证返回 401 | 认证拦截 |
| | 无权限管理员保存设置返回 403 | 权限中间件拦截，错误码 `40101` |
| | 超管访问设置页面返回 200 | 应用未安装时优雅降级为空分组，页面仍渲染 |
| | 超管保存设置接口可达返回统一结构 | 路由/控制器/中间件联通，响应结构 `code/msg/data/timestamp` |

> **执行方式**：`phpunit.xml` 仅收录框架 `tests/Unit`、`tests/Feature`，应用测试须显式指定路径单独执行：
>
> ```bash
> php artisan test app/Apps/NiurenBoxcode/Tests
> ```
>
> **注意**：框架对 `NotFoundHttpException` 的处理，HTML 请求会返回 `errors.404` 视图但状态码为 200（软 404），仅 JSON 请求返回真正的 404。故涉及 404 断言的测试须使用 `getJson()` 触发 JSON 响应。

## 演示数据填充

`Console/SeedCommand.php` 提供 Artisan 命令，向**当前环境的真实数据库**灌入覆盖全部 17 张业务表的演示数据，用于前后台页面联调与验收。命令在 `ServiceProvider::boot()` 中注册（仅控制台环境，且用 `class_exists` 过滤，故 `.exportignore` 排除 `Console/` 后不影响 Web 启动）。

```bash
php artisan boxcode:seed          # 幂等填充：业务表已有数据则跳过对应模块
php artisan boxcode:seed --fresh  # 先按外键倒序清空 17 张业务表，再重新填充
```

### 行为约定

| 项 | 说明 |
|------|------|
| 用户来源 | 复用 `users` / `admin_users` 现有**启用**账号，不新建用户；启用用户少于 10 个时中止并提示 |
| 幂等策略 | 模块级「表非空即跳过」，重复执行不产生重复数据；`--fresh` 时先 truncate 再填充 |
| 事务 | 全部写入包裹在 `DB::transaction` 中，任一步失败整体回滚，不留半截数据 |
| 时间戳 | 通过 `backdate()` 统一写入 `create_time`（17 个模型均将 `CREATED_AT` 重定义为 `create_time`），并回填出真实的时间跨度 |
| 图片资源 | 引用 `public/uploads/test-screenshots/shotNN.png` 真实文件，前后台可直接显示 |
| 安装包/源码 | 按应用「文件存储口径」写入**带 `/storage/` 前缀**的相对路径，并在 `storage/app/public/niuren.boxcode/files/` 下生成对应的**小体积占位文件**，使下载链路可端到端跑通。占位文件仅数十至数百字节，库中 `file_size` 仍为声明体积（`downloadFile()` 不校验体积与哈希，前台展示不受影响） |
| 符号链接 | 下载依赖 `public/storage` → `storage/app/public`。命令在前置检查中检测该链接，缺失时输出告警并提示执行 `php artisan storage:link` |
| 计数回填 | 填充完成后统一回填软件的下载数/收藏数/评论数/评分，以及开发者的 `software_count`、`total_downloads` |
| 缓存清理 | 填充成功后自动调用 `CacheService::flushApp()`。分类树缓存 TTL 达 1 小时，不清理会导致新数据长时间不可见 |

### 数据覆盖

分类 16（含 1 条禁用）、软件 13（通过 9 / 待审 2 / 驳回 1 / 下架 1，含停用与平台收录无开发者的边界样本）、版本 20、截图 24、标签 36、开发者 5（个人 3 / 企业 2，含禁用与 `software_count=0`）、入驻申请 4（待审 2 / 通过 1 / 驳回 1）、举报 6（处理状态全覆盖）、申诉 3（审核管理员刻意区别于对应举报的处理人，满足审核回避）、友链 5（含禁用）、收藏 16、评分 18、评论 17（多层回复 + 隐藏）、下载日志 28（含未登录与源码下载；该表随前台真实下载持续自增，实测数量可能高于此值）、通知 13（7 种类型 + 全体公告）、通知偏好 4、安全扫描 12（引擎 × 结果全组合）。

### 踩坑记录：缓存中禁止存放对象

Laravel 13 的 `config/cache.php` 设有 `'serializable_classes' => false`，`CacheManager::getSerializableClasses()` 会原样返回 `false`，`RedisStore::unserialize()` 遂执行 `unserialize($value, ['allowed_classes' => false])`——**任何对象从缓存取出后都会变成 `__PHP_Incomplete_Class`**，一旦对其调用方法即抛出：

```
The script tried to call a method on an incomplete object.
Please ensure that the class definition "Illuminate\Database\Eloquent\Collection" ...
```

因此本应用**只能缓存数组或标量**，禁止缓存 Eloquent `Collection` / `Model`。已排查确认安全的缓存点：`Home\IndexController::index()` 的三个软件列表（经 `rememberSoftware()` 只缓存 ID 数组，取出后按原 scope 还原为 Eloquent 集合，视图零改动）、`featured()`/`latest()`/`popular()` 三个 API（使用 `CacheService::keyApiFeatured()` / `keyApiLatest()` / `keyApiPopular()` 独立缓存键，避免与页面版互相污染，入缓存前统一 `->map(...)->all()`）、分类树（闭包内构建纯数组）、sitemap（XML 字符串）、`Middleware\CheckAppPermission`（`getAllPermissions(): array`）。`CacheService::clearHome()` 已同步追加三个 API 键的 forget。

## 缺陷修复记录

以下缺陷均为填充演示数据、跑通前后台联调时发现的**既有缺陷**（与演示数据无关，清空数据同样复现），已逐项修复并验证。

| 编号 | 现象 | 根因 | 修法 |
|------|------|------|------|
| A | 首页在**缓存命中**时返回 500，首次请求正常 | `IndexController` 6 处缓存点把 `->get()` 的 Eloquent `Collection` 直接入缓存，取出即 `__PHP_Incomplete_Class`；且页面版与 API 版共用同一批缓存键，互相污染 | 新增私有方法 `rememberSoftware()` 只缓存 ID 数组、取出后按原 scope 还原 Eloquent 集合（视图零改动）；三个 API 改用独立缓存键并 `->map(...)->all()`；`clearHome()` 追加三行 forget |
| B | `path` 模式下前台所有链接落到站点根路径，命中软 404（状态码仍 200） | 视图按 `domain` 模式书写，硬编码 `url('/xxx')`、`href="/pc"` 等根路径 | `Helpers/functions.php` 新增 `boxcode_home_base()` / `boxcode_url()` / `boxcode_is_active()`；24 个前台视图共 382 处链接与高亮判断改用新函数；`robots()` / `sitemap()` 输出的 URL 同步加前缀 |
| C | 下载功能完全不可用 | ① `Routes/home.php` 在 `name('niuren.boxcode.home.')` 分组内又写了全名 `niuren.boxcode.download.file`，Laravel 拼接后 `temporarySignedRoute()` 抛 `RouteNotFoundException`；② 文件路径缺 `/storage/` 前缀；③ `public/storage` 符号链接不存在 | 路由名改为 `download.file`（组内不写前缀）；按「文件存储口径」写入带前缀路径并生成占位文件；执行 `php artisan storage:link` |
| D | 5 个法律条款页全部 500 | `legalPage(string $page)` 的路由路径中无 `{page}` 参数，Laravel **不会**用方法签名默认值补参，抛 `ArgumentCountError` | 5 条路由逐条 `->defaults('page', 'xxx')`；控制器内加白名单校验 + `abort(404)` |
| E | 分类页/详情页 title 与 meta 出现双空格，面包屑显示英文标识 `pc` | `$category->platform_name` 在全应用**无任何定义**（既非数据库字段也非 accessor），视图以 `?? ''` / `?? '多平台'` 兜底后得到空串 | `Views/Home/category.blade.php` 与 `Views/Home/software/detail.blade.php` 顶部统一 `@php` 定义 `$platformLabels` / `$platformLabel`，替换 title、description、keywords 与 JSON-LD 面包屑共 8 处引用，并移除正文内的重复定义 |
| F | `status=0` 的禁用分类前台仍可 200 访问 | `IndexController` 中 `Category::enabled()` 用了 3 处（`platform()` / `categoryTree()` / `sitemap()`），唯独 `category()` 是裸 `where('slug', ...)` | `category()` 改为 `Category::enabled()->where('slug', ...)->first()`，与其余三处口径一致 |
| G | 5 个法律条款页的内容区左右边界与同页头部/页脚不对齐，比主体窄 340px | `:root` 已定义 `--max-width:1200px`，同页 `.header-inner` / `.footer-inner` 与全部主体前台页面均使用该变量，唯独 `.legal-container` 硬编码 `max-width:860px` | `Views/Home/legal/` 下 5 个视图的 `.legal-container` 统一改为 `max-width:var(--max-width)`，与主体 `.container`（1200px + `padding:0 20px`）口径一致；实测 5 页均 200，`var(--max-width)` 使用数由 2 处增至 3 处，无 `860px` 残留 |

另修复两处同源问题：导航栏「当前平台」高亮 17 处因 `request()->is('pc*')` 在 `path` 模式下永不匹配而失效，统一改用 `boxcode_is_active()`；`Views/Home/tag.blade.php` 面包屑第二级指向未注册的 `/tags` 路由（既有死链），已移除该层级。

**验证结论**：首页冷/热各 3 次请求均 200 且响应体一致；三个 API 冷/热字节完全一致；`download_type=1` / `2` 均下载成功、`Content-Disposition` 文件名正确、`download_log` 精确 +2 且三处计数正确自增；5 个法律页全部 200；4 个启用分类页 title 无双空格、keywords 与 BreadcrumbList 平台名为中文；`/other/archived` 转为软 404；sitemap 28 个 loc 全带前缀、0 双斜杠；28 个前台页面可达性扫描仅 2 个软 404，均取证为合法业务行为（禁用开发者主页、无源码软件的源码页）。

> **改动范围校验注意**：`code/.gitignore` 含 `/app/Apps/*`，本应用**不受 git 追踪**，`git status` 看不到应用内改动。校验框架保护区须用 `git status --short`（反向有效，可暴露白名单外的框架文件改动），校验白名单内改动须用 `LastWriteTime` 时间戳交叉比对；`git status --ignored=matching` 可确认 `public/storage/`、`storage/app/public/niuren.boxcode/` 均为 ignored 状态、不污染仓库。