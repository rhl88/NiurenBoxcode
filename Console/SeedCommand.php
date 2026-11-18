<?php

namespace App\Apps\NiurenBoxcode\Console;

use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\Comment;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\DeveloperApplication;
use App\Apps\NiurenBoxcode\Models\DownloadLog;
use App\Apps\NiurenBoxcode\Models\Favorite;
use App\Apps\NiurenBoxcode\Models\FriendLink;
use App\Apps\NiurenBoxcode\Models\Notification;
use App\Apps\NiurenBoxcode\Models\NotificationPreference;
use App\Apps\NiurenBoxcode\Models\Rating;
use App\Apps\NiurenBoxcode\Models\Report;
use App\Apps\NiurenBoxcode\Models\ReportAppeal;
use App\Apps\NiurenBoxcode\Models\SecurityScan;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Apps\NiurenBoxcode\Models\SoftwareScreenshot;
use App\Apps\NiurenBoxcode\Models\SoftwareTag;
use App\Apps\NiurenBoxcode\Models\SoftwareVersion;
use App\Apps\NiurenBoxcode\Services\CacheService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 盒码 · 演示数据填充命令
 *
 * 用法：
 *   php artisan boxcode:seed          幂等填充（业务表已有数据则跳过对应模块）
 *   php artisan boxcode:seed --fresh  先清空 17 张业务表，再重新填充
 *
 * 约定：
 *   - 复用 users / admin_users 现有启用账号，不新建用户；用户不足时中止并提示。
 *   - 图片字段写入 public/uploads/test-screenshots 下的真实文件路径，前后台可直接显示。
 *   - 安装包/源码字段按应用真实上传约定写入 /storage/niuren.boxcode/files/... 路径，
 *     并在 storage/app/public 下生成同路径的小体积占位文件，使下载流程可端到端跑通。
 *   - 占位文件仅 1KB 左右，file_size 仍写软件模板声明的真实体积，用于前台展示效果；
 *     下载链路只校验文件是否存在，不校验大小与哈希，故不影响功能验证。
 *   - 依赖 public/storage 符号链接（php artisan storage:link），命令会自动检测并提示。
 */
class SeedCommand extends Command
{
    protected $signature = 'boxcode:seed
                            {--fresh : 先清空已有数据再填充}';

    protected $description = '为盒码应用填充演示数据（17 张业务表全覆盖）';

    /** 业务表清单，按外键依赖倒序排列（清空时依次 truncate） */
    private const TABLES_DESC = [
        'app_niuren_boxcode_security_scans',
        'app_niuren_boxcode_notification_prefs',
        'app_niuren_boxcode_notifications',
        'app_niuren_boxcode_download_logs',
        'app_niuren_boxcode_comments',
        'app_niuren_boxcode_ratings',
        'app_niuren_boxcode_favorites',
        'app_niuren_boxcode_friend_links',
        'app_niuren_boxcode_report_appeals',
        'app_niuren_boxcode_reports',
        'app_niuren_boxcode_developer_applications',
        'app_niuren_boxcode_developers',
        'app_niuren_boxcode_software_tags',
        'app_niuren_boxcode_software_screenshots',
        'app_niuren_boxcode_software_versions',
        'app_niuren_boxcode_software',
        'app_niuren_boxcode_categories',
    ];

    /** 演示图片目录（public 下真实存在，共 shot01~shot25） */
    private const SHOT_DIR = '/uploads/test-screenshots/shot';

    /** 演示图片总数，截图序号在此范围内循环取用 */
    private const SHOT_TOTAL = 25;

    /** 安装包存放目录，与 manifest.json 的 upload_dir_files、handleUpload() 的 store() 入参一致 */
    private const FILE_DIR = 'niuren.boxcode/files';

    /**
     * 落库路径前缀
     * handleUpload() 返回 '/storage/' . $path，downloadFile() 再用 public_path(ltrim($path,'/'))
     * 还原为 public/storage/...，经符号链接指向 storage/app/public/...，故两处口径必须一致。
     */
    private const FILE_URL_PREFIX = '/storage/';

    /** 填充最少需要的启用用户数 */
    private const MIN_USERS = 10;

    /** 分类树：key 供软件模板引用，parent 为 null 表示一级平台分类 */
    private const CATEGORIES = [
        ['key' => 'pc', 'parent' => null, 'name' => '桌面软件', 'slug' => 'desktop', 'platform' => 'pc',
            'icon' => 'desktop', 'description' => 'Windows / macOS / Linux 桌面端软件', 'sort' => 100, 'status' => 1],
        ['key' => 'mobile', 'parent' => null, 'name' => '移动应用', 'slug' => 'mobile', 'platform' => 'mobile',
            'icon' => 'mobile', 'description' => 'Android / iOS 移动端应用', 'sort' => 90, 'status' => 1],
        ['key' => 'web', 'parent' => null, 'name' => 'Web 应用', 'slug' => 'web', 'platform' => 'web',
            'icon' => 'globe', 'description' => '浏览器直接访问的在线应用', 'sort' => 80, 'status' => 1],
        ['key' => 'other', 'parent' => null, 'name' => '其他资源', 'slug' => 'other', 'platform' => 'other',
            'icon' => 'cube', 'description' => '命令行工具、数据集等资源', 'sort' => 70, 'status' => 1],
        ['key' => 'office', 'parent' => 'pc', 'name' => '办公效率', 'slug' => 'office', 'platform' => 'pc',
            'icon' => 'briefcase', 'description' => '文档、表格、待办、笔记类工具', 'sort' => 100, 'status' => 1],
        ['key' => 'devtools', 'parent' => 'pc', 'name' => '开发工具', 'slug' => 'devtools', 'platform' => 'pc',
            'icon' => 'code', 'description' => '编辑器、调试器、代码管理工具', 'sort' => 90, 'status' => 1],
        ['key' => 'imaging', 'parent' => 'pc', 'name' => '图像处理', 'slug' => 'imaging', 'platform' => 'pc',
            'icon' => 'image', 'description' => '修图、截图、图标制作工具', 'sort' => 80, 'status' => 1],
        ['key' => 'system', 'parent' => 'pc', 'name' => '系统工具', 'slug' => 'system', 'platform' => 'pc',
            'icon' => 'cogs', 'description' => '清理、压缩、备份、监控工具', 'sort' => 70, 'status' => 1],
        ['key' => 'social', 'parent' => 'mobile', 'name' => '社交沟通', 'slug' => 'social', 'platform' => 'mobile',
            'icon' => 'comments', 'description' => '即时通讯与社区类应用', 'sort' => 100, 'status' => 1],
        ['key' => 'media', 'parent' => 'mobile', 'name' => '影音播放', 'slug' => 'media', 'platform' => 'mobile',
            'icon' => 'play-circle', 'description' => '音乐、视频播放与录制应用', 'sort' => 90, 'status' => 1],
        ['key' => 'life', 'parent' => 'mobile', 'name' => '生活助手', 'slug' => 'life', 'platform' => 'mobile',
            'icon' => 'heart', 'description' => '记账、健康、日程类应用', 'sort' => 80, 'status' => 1],
        ['key' => 'enterprise', 'parent' => 'web', 'name' => '企业管理', 'slug' => 'enterprise', 'platform' => 'web',
            'icon' => 'building', 'description' => 'CRM、ERP、OA 等企业级系统', 'sort' => 100, 'status' => 1],
        ['key' => 'cms', 'parent' => 'web', 'name' => '内容站点', 'slug' => 'cms', 'platform' => 'web',
            'icon' => 'newspaper-o', 'description' => '博客、CMS、论坛建站程序', 'sort' => 90, 'status' => 1],
        ['key' => 'cli', 'parent' => 'other', 'name' => '命令行工具', 'slug' => 'cli', 'platform' => 'other',
            'icon' => 'terminal', 'description' => '终端与脚本工具集', 'sort' => 100, 'status' => 1],
        ['key' => 'datasets', 'parent' => 'other', 'name' => '数据集', 'slug' => 'datasets', 'platform' => 'other',
            'icon' => 'database', 'description' => '开放数据集与示例语料', 'sort' => 90, 'status' => 1],
        ['key' => 'archived', 'parent' => 'other', 'name' => '已归档分类', 'slug' => 'archived', 'platform' => 'other',
            'icon' => 'archive', 'description' => '禁用状态分类，用于验证状态筛选', 'sort' => 10, 'status' => 0],
    ];

    /** 开发者：type 1-个人 2-企业；id_card 由模型访问器自动加密 */
    private const DEVELOPERS = [
        ['key' => 'linmo', 'user_index' => 0, 'identifier' => 'dev_linmo', 'name' => '林墨', 'type' => 1,
            'slogan' => '把重复劳动交给工具', 'introduction' => '独立开发者，专注桌面效率工具与开发辅助脚本，'
                . '代表作品为代码片段管家与轻压内容站。', 'website' => 'https://linmo.dev',
            'email' => 'linmo@example.com', 'wechat' => 'linmo_dev', 'github' => 'linmo-dev',
            'enterprise_name' => '', 'enterprise_license' => '', 'real_name' => '林墨',
            'id_card' => '330106199003074512', 'avatar_index' => 1, 'status' => 1],
        ['key' => 'pixel', 'user_index' => 1, 'identifier' => 'studio_pixel', 'name' => '像素工作室', 'type' => 2,
            'slogan' => '让界面回到应有的样子', 'introduction' => '专注图像与移动端体验的小型工作室，'
                . '团队 8 人，服务过 30 余家企业客户。', 'website' => 'https://pixel-studio.example.com',
            'email' => 'hi@pixel-studio.example.com', 'wechat' => 'pixel_studio', 'github' => 'pixel-studio',
            'enterprise_name' => '杭州像素网络科技有限公司', 'enterprise_license' => '91330100MA2XXXXX7B',
            'real_name' => '沈亦', 'id_card' => '330106198811223344', 'avatar_index' => 2, 'status' => 1],
        ['key' => 'chenzhou', 'user_index' => 2, 'identifier' => 'dev_chenzhou', 'name' => '陈舟', 'type' => 1,
            'slogan' => '老软件的守墓人', 'introduction' => '维护若干已停止更新的工具软件，'
                . '因违规举报被平台禁用，用于验证禁用开发者的前台隐藏逻辑。', 'website' => '',
            'email' => 'chenzhou@example.com', 'wechat' => '', 'github' => 'chenzhou',
            'enterprise_name' => '', 'enterprise_license' => '', 'real_name' => '陈舟',
            'id_card' => '110101197905061234', 'avatar_index' => null, 'status' => 0],
        ['key' => 'ringlab', 'user_index' => 3, 'identifier' => 'ring_lab', 'name' => '环聊实验室', 'type' => 2,
            'slogan' => '沟通可以更安静', 'introduction' => '聚焦即时通讯与企业协作产品的研发团队，'
                . '主张开源与自托管。', 'website' => 'https://ringlab.example.com',
            'email' => 'contact@ringlab.example.com', 'wechat' => 'ringlab_cn', 'github' => 'ringlab',
            'enterprise_name' => '深圳环聊信息技术有限公司', 'enterprise_license' => '91440300MA5XXXXX2K',
            'real_name' => '周澈', 'id_card' => '440301199203157788', 'avatar_index' => 3, 'status' => 1],
        ['key' => 'wutong', 'user_index' => 4, 'identifier' => 'dev_wutong', 'name' => '吴桐', 'type' => 1,
            'slogan' => '写点有用的东西', 'introduction' => '新入驻开发者，尚未发布任何软件，'
                . '用于验证 software_count 为 0 的边界展示。', 'website' => 'https://wutong.example.com',
            'email' => 'wutong@example.com', 'wechat' => '', 'github' => 'wutong',
            'enterprise_name' => '', 'enterprise_license' => '', 'real_name' => '吴桐',
            'id_card' => '510104199612098899', 'avatar_index' => null, 'status' => 1],
    ];

    /** 入驻申请：review_status 0-待审 1-通过 2-驳回 */
    private const DEVELOPER_APPLICATIONS = [
        ['key' => 'a1', 'user_index' => 5, 'type' => 1, 'identifier' => 'dev_suwei', 'name' => '苏薇',
            'slogan' => '把笔记写成产品', 'introduction' => '五年产品经理经验，业余时间开发 Markdown 笔记工具。',
            'website' => 'https://suwei.example.com', 'email' => 'suwei@example.com', 'wechat' => 'suwei_note',
            'github' => 'suwei', 'enterprise_name' => '', 'enterprise_license' => '', 'real_name' => '苏薇',
            'id_card' => '320102199408112233', 'expertise_areas' => 'Markdown 编辑器,知识管理,本地优先架构',
            'representative_works' => '《纸间笔记》内测版,《Markdown 速查手册》开源项目',
            'review_status' => 0, 'review_remark' => '', 'review_admin' => null, 'review_days_ago' => null,
            'days_ago' => 1],
        ['key' => 'a2', 'user_index' => 6, 'type' => 2, 'identifier' => 'nova_soft', 'name' => '新星软件',
            'slogan' => '企业级工具供应商', 'introduction' => '成立于 2019 年，主营企业内部管理系统与数据看板。',
            'website' => 'https://nova-soft.example.com', 'email' => 'bd@nova-soft.example.com',
            'wechat' => 'nova_soft_bd', 'github' => '', 'enterprise_name' => '北京新星软件股份有限公司',
            'enterprise_license' => '91110108MA01XXXX4T', 'real_name' => '韩磊',
            'id_card' => '110108198706054321', 'expertise_areas' => '数据可视化,权限体系,私有化部署',
            'representative_works' => '《新星看板》,《星云 OA》',
            'review_status' => 0, 'review_remark' => '', 'review_admin' => null, 'review_days_ago' => null,
            'days_ago' => 4],
        ['key' => 'a3', 'user_index' => 7, 'type' => 1, 'identifier' => 'dev_gaoyang', 'name' => '高阳',
            'slogan' => '命令行爱好者', 'introduction' => '后端工程师，长期维护若干开源 CLI 工具。',
            'website' => 'https://gaoyang.example.com', 'email' => 'gaoyang@example.com', 'wechat' => '',
            'github' => 'gaoyang', 'enterprise_name' => '', 'enterprise_license' => '', 'real_name' => '高阳',
            'id_card' => '370202199110203344', 'expertise_areas' => 'Go,Rust,终端工具链',
            'representative_works' => '《tlog》日志切割工具,《qhttp》压测脚本',
            'review_status' => 1, 'review_remark' => '资料齐全，代表作品可验证，准予入驻。', 'review_admin' => 0,
            'review_days_ago' => 16, 'days_ago' => 18],
        ['key' => 'a4', 'user_index' => 8, 'type' => 2, 'identifier' => 'bluebridge', 'name' => '蓝桥科技',
            'slogan' => '连接每一台设备', 'introduction' => '物联网方案商，希望上架设备管理后台系统。',
            'website' => 'https://bluebridge.example.com', 'email' => 'info@bluebridge.example.com',
            'wechat' => 'bluebridge_iot', 'github' => '', 'enterprise_name' => '蓝桥科技（苏州）有限公司',
            'enterprise_license' => '', 'real_name' => '许静', 'id_card' => '320505198512129900',
            'expertise_areas' => '物联网,设备管理,边缘计算', 'representative_works' => '《蓝桥设备云》',
            'review_status' => 2, 'review_remark' => '营业执照号缺失，无法完成企业主体核验，请补齐后重新提交。',
            'review_admin' => 1, 'review_days_ago' => 22, 'days_ago' => 25],
    ];

    /**
     * 软件模板：audit_status 0-待审 1-通过 2-驳回 3-已下架；developer 为 null 表示平台收录
     * versions 中的 days_ago 表示距今天数，index 0 为最新版
     */
    private const SOFTWARE_A = [
        ['key' => 'boxmark', 'name' => '盒码标记', 'slug' => 'boxmark', 'category' => 'office',
            'platform_category' => 'pc', 'platform' => 'pc', 'icon_index' => 4, 'shot_index' => 5,
            'summary' => '轻量级桌面书签与标签管理器，支持全文检索与多端同步。',
            'description' => "## 功能特性\n\n- 无限层级标签，支持标签交集筛选\n- 全文检索书签标题、备注与快照正文\n"
                . "- 通过 WebDAV 在多台设备间同步\n- 支持从 Chrome / Edge / Firefox 一键导入\n\n"
                . "## 适用人群\n\n需要管理上千条链接的知识工作者与研发人员。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'C#',
            'supported_languages' => '简体中文,English', 'developer' => null, 'audit_status' => 1,
            'audit_remark' => '资料完整，安装包扫描通过。', 'audit_days_ago' => 62, 'is_featured' => 1,
            'sort' => 100, 'status' => 1, 'days_ago' => 65, 'view_count' => 4820,
            'website' => 'https://boxmark.example.com', 'demo_url' => '', 'video_url' => '',
            'tags' => ['书签管理', '效率工具', '多端同步'],
            'versions' => [
                ['version_no' => '2.3.1', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 3, 'size_mb' => 18,
                    'changelog' => "### 2.3.1\n\n- 修复同步冲突时标签丢失的问题\n- 优化全文索引构建速度约 40%"],
                ['version_no' => '2.3.0', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 21, 'size_mb' => 18,
                    'changelog' => "### 2.3.0\n\n- 新增 WebDAV 同步通道\n- 支持导入 Firefox 书签"],
                ['version_no' => '2.2.0', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 58, 'size_mb' => 16,
                    'changelog' => "### 2.2.0\n\n- 重构标签树渲染逻辑"],
            ]],
        ['key' => 'snippet-keeper', 'name' => '代码片段管家', 'slug' => 'snippet-keeper', 'category' => 'devtools',
            'platform_category' => 'pc', 'platform' => 'pc', 'icon_index' => 7, 'shot_index' => 8,
            'summary' => '面向开发者的本地代码片段库，支持 40 余种语言高亮与全局快捷键唤起。',
            'description' => "## 功能特性\n\n- 40+ 语言语法高亮，Monaco 编辑器内核\n- 全局快捷键唤起，输入即搜索\n"
                . "- 片段支持参数占位符与变量替换\n- 数据全部本地存储，可选 Git 仓库备份\n\n"
                . "## 开源协议\n\nMIT，欢迎提交 Issue 与 PR。",
            'has_source_code' => 1, 'open_source_license' => 'MIT', 'dev_language' => 'TypeScript',
            'supported_languages' => '简体中文,English,日本語', 'developer' => 'linmo', 'audit_status' => 1,
            'audit_remark' => '开源协议与源码包一致，通过。', 'audit_days_ago' => 40, 'is_featured' => 1,
            'sort' => 95, 'status' => 1, 'days_ago' => 43, 'view_count' => 6135,
            'website' => 'https://github.com/linmo-dev/snippet-keeper',
            'demo_url' => 'https://snippet-keeper.example.com/demo', 'video_url' => '',
            'dev_environment' => 'Node.js 20+, pnpm 9+',
            'compile_guide' => "```bash\npnpm install\npnpm build\n```\n\n产物位于 `dist/` 目录。",
            'source_usage_guide' => '解压源码包后执行 `pnpm install && pnpm dev` 即可启动开发模式。',
            'disclaimer' => '源码按 MIT 协议提供，二次分发请保留版权声明。',
            'tags' => ['代码片段', '开发效率', '开源'],
            'versions' => [
                ['version_no' => '1.8.0', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 6, 'size_mb' => 42,
                    'changelog' => "### 1.8.0\n\n- 新增片段参数占位符\n- 修复深色主题下的滚动条样式"],
                ['version_no' => '1.7.2', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 34, 'size_mb' => 41,
                    'changelog' => "### 1.7.2\n\n- 修复导入大文件时的内存溢出"],
            ]],
        ['key' => 'pixel-tuner', 'name' => '像素调色师', 'slug' => 'pixel-tuner', 'category' => 'imaging',
            'platform_category' => 'pc', 'platform' => 'pc', 'icon_index' => 10, 'shot_index' => 11,
            'summary' => '批量图片调色与压缩工具，专为电商主图与产品图设计。',
            'description' => "## 功能特性\n\n- 批量调色：亮度、对比度、饱和度、色温一次搞定\n"
                . "- 智能压缩，WebP / AVIF 输出，体积平均下降 65%\n- 支持水印模板与批量尺寸裁切",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'Python',
            'supported_languages' => '简体中文', 'developer' => 'pixel', 'audit_status' => 1,
            'audit_remark' => '功能与描述一致，通过。', 'audit_days_ago' => 33, 'is_featured' => 0,
            'sort' => 80, 'status' => 1, 'days_ago' => 35, 'view_count' => 2274,
            'website' => 'https://pixel-studio.example.com/tuner', 'demo_url' => '', 'video_url' => '',
            'tags' => ['图像处理', '批量压缩', '电商'],
            'versions' => [
                ['version_no' => '3.1.0', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 12, 'size_mb' => 66,
                    'changelog' => "### 3.1.0\n\n- 新增 AVIF 输出支持\n- 批处理队列可暂停与续传"],
            ]],
        ['key' => 'legacy-archiver', 'name' => '归档压缩工具', 'slug' => 'legacy-archiver', 'category' => 'system',
            'platform_category' => 'pc', 'platform' => 'pc', 'icon_index' => 13, 'shot_index' => 14,
            'summary' => '支持 20 余种压缩格式的老牌归档工具。',
            'description' => "## 说明\n\n本软件因开发者账号被禁用，已由平台下架，仅用于验证下架状态的前后台展示。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'C++',
            'supported_languages' => '简体中文,English', 'developer' => 'chenzhou', 'audit_status' => 3,
            'audit_remark' => '经核实存在捆绑推广行为，予以下架处理。', 'audit_days_ago' => 9,
            'is_featured' => 0, 'sort' => 10, 'status' => 1, 'days_ago' => 120, 'view_count' => 8890,
            'website' => '', 'demo_url' => '', 'video_url' => '',
            'tags' => ['压缩解压', '系统工具'],
            'versions' => [
                ['version_no' => '5.9.0', 'audit_status' => 3, 'is_current' => 1, 'days_ago' => 9, 'size_mb' => 12,
                    'changelog' => "### 5.9.0\n\n- 该版本已随软件一并下架"],
            ]],
        ['key' => 'pocket-notes', 'name' => '口袋笔记', 'slug' => 'pocket-notes', 'category' => 'life',
            'platform_category' => 'mobile', 'platform' => 'mobile', 'icon_index' => 16, 'shot_index' => 17,
            'summary' => '离线优先的移动端笔记应用，支持手写与录音转写。',
            'description' => "## 功能特性\n\n- 离线可用，联网后自动合并冲突\n- 手写笔迹压感适配，支持 Apple Pencil\n"
                . "- 录音实时转写，转写结果可全文检索\n\n## 隐私\n\n所有数据默认仅存于本地设备。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'Kotlin / Swift',
            'supported_languages' => '简体中文,English', 'developer' => 'pixel', 'audit_status' => 1,
            'audit_remark' => '隐私说明清晰，通过。', 'audit_days_ago' => 26, 'is_featured' => 1,
            'sort' => 88, 'status' => 1, 'days_ago' => 28, 'view_count' => 5310,
            'website' => 'https://pixel-studio.example.com/pocket-notes', 'demo_url' => '', 'video_url' => '',
            'tags' => ['笔记', '离线优先', '录音转写'],
            'versions' => [
                ['version_no' => '4.0.2', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 2, 'size_mb' => 27,
                    'changelog' => "### 4.0.2\n\n- 修复部分机型手写延迟\n- 转写模型体积缩减 30%"],
                ['version_no' => '4.0.0', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 26, 'size_mb' => 31,
                    'changelog' => "### 4.0.0\n\n- 全新离线同步引擎"],
            ]],
        ['key' => 'chat-ring', 'name' => '环聊', 'slug' => 'chat-ring', 'category' => 'social',
            'platform_category' => 'mobile', 'platform' => 'mobile', 'icon_index' => 19, 'shot_index' => 20,
            'summary' => '可自托管的开源即时通讯应用，端到端加密。',
            'description' => "## 功能特性\n\n- 端到端加密的私聊与群聊\n- 服务端可自托管，提供 Docker Compose 一键部署\n"
                . "- 支持消息撤回、已读回执、文件传输\n\n## 开源协议\n\nAGPL-3.0。",
            'has_source_code' => 1, 'open_source_license' => 'AGPL-3.0', 'dev_language' => 'Dart',
            'supported_languages' => '简体中文,English', 'developer' => 'ringlab', 'audit_status' => 1,
            'audit_remark' => '开源项目，服务端部署文档完备。', 'audit_days_ago' => 19, 'is_featured' => 0,
            'sort' => 75, 'status' => 1, 'days_ago' => 22, 'view_count' => 3986,
            'website' => 'https://ringlab.example.com', 'demo_url' => 'https://demo.ringlab.example.com',
            'video_url' => '', 'dev_environment' => 'Flutter 3.24+, Docker 24+',
            'compile_guide' => "```bash\nflutter pub get\nflutter build apk --release\n```",
            'source_usage_guide' => '服务端使用仓库内 `docker-compose.yml` 启动，客户端修改 `API_BASE_URL` 指向自建地址。',
            'disclaimer' => 'AGPL-3.0 要求衍生作品同样开源，商用前请评估合规风险。',
            'tags' => ['即时通讯', '端到端加密', '自托管'],
            'versions' => [
                ['version_no' => '0.9.5', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 5, 'size_mb' => 35,
                    'changelog' => "### 0.9.5\n\n- 群聊支持 500 人\n- 修复 Android 14 推送不稳定"],
            ]],
        ['key' => 'mini-player', 'name' => '轻听播放器', 'slug' => 'mini-player', 'category' => 'media',
            'platform_category' => 'mobile', 'platform' => 'mobile', 'icon_index' => 22, 'shot_index' => 23,
            'summary' => '极简本地音乐播放器，无广告、无联网权限。',
            'description' => "## 说明\n\n该软件已被开发者主动停用，用于验证 status=0 时前台列表不可见的逻辑。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'Kotlin',
            'supported_languages' => '简体中文', 'developer' => 'pixel', 'audit_status' => 1,
            'audit_remark' => '通过。', 'audit_days_ago' => 48, 'is_featured' => 0, 'sort' => 60, 'status' => 0,
            'days_ago' => 50, 'view_count' => 1502,
            'website' => '', 'demo_url' => '', 'video_url' => '',
            'tags' => ['音乐播放', '无广告'],
            'versions' => [
                ['version_no' => '1.2.0', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 48, 'size_mb' => 8,
                    'changelog' => "### 1.2.0\n\n- 新增歌词滚动显示"],
            ]],
    ];

    /** 软件模板（续） */
    private const SOFTWARE_B = [
        ['key' => 'apollo-installer', 'name' => '阿波罗安装包', 'slug' => 'apollo-installer', 'category' => 'life',
            'platform_category' => 'mobile', 'platform' => 'mobile', 'icon_index' => null, 'shot_index' => 25,
            'summary' => '一键下载并安装第三方 APK 的辅助工具。',
            'description' => "## 说明\n\n本软件审核未通过，用于验证驳回状态与举报、处罚流程的联动展示。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'Java',
            'supported_languages' => '简体中文', 'developer' => 'chenzhou', 'audit_status' => 2,
            'audit_remark' => '安装包内检测到未声明的推广 SDK，且缺少隐私政策，不予通过。',
            'audit_days_ago' => 7, 'is_featured' => 0, 'sort' => 20, 'status' => 1, 'days_ago' => 8,
            'view_count' => 214, 'website' => '', 'demo_url' => '', 'video_url' => '',
            'tags' => ['安装包', 'APK'],
            'versions' => [
                ['version_no' => '1.0.0', 'audit_status' => 2, 'is_current' => 0, 'days_ago' => 8, 'size_mb' => 6,
                    'changelog' => "### 1.0.0\n\n- 首次提交"],
            ]],
        ['key' => 'open-crm', 'name' => '开源客户管家', 'slug' => 'open-crm', 'category' => 'enterprise',
            'platform_category' => 'web', 'platform' => 'web', 'icon_index' => null, 'shot_index' => null,
            'summary' => '面向中小团队的开源 CRM，覆盖线索、商机、合同与回款全流程。',
            'description' => "## 功能特性\n\n- 线索公海与自动分配规则\n- 销售漏斗看板与业绩排行榜\n"
                . "- 合同、回款、发票三单联动\n- 细粒度字段级权限控制\n\n## 技术栈\n\nLaravel 11 + Vue 3 + MySQL 8。",
            'has_source_code' => 1, 'open_source_license' => 'Apache-2.0', 'dev_language' => 'PHP',
            'supported_languages' => '简体中文,English', 'developer' => 'ringlab', 'audit_status' => 1,
            'audit_remark' => '文档完善，功能可验证。', 'audit_days_ago' => 14, 'is_featured' => 1,
            'sort' => 92, 'status' => 1, 'days_ago' => 15, 'view_count' => 7428,
            'website' => 'https://open-crm.example.com', 'demo_url' => 'https://demo.open-crm.example.com',
            'video_url' => 'https://video.example.com/open-crm-intro',
            'dev_environment' => 'PHP 8.3, MySQL 8.0, Node.js 20+, Composer 2.7',
            'compile_guide' => "```bash\ncomposer install\ncp .env.example .env\nphp artisan key:generate\n"
                . "php artisan migrate --seed\npnpm install && pnpm build\n```",
            'source_usage_guide' => '部署完成后访问 `/install` 完成初始化，默认管理员账号见 `.env` 中的 `INIT_ADMIN`。',
            'disclaimer' => '本系统用于演示，请勿直接承载真实客户数据。',
            'tags' => ['CRM', '企业协作', '开源', 'Laravel'],
            'versions' => [
                ['version_no' => '2.6.0', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 4, 'size_mb' => 88,
                    'changelog' => "### 2.6.0\n\n- 新增字段级权限\n- 销售漏斗支持自定义阶段"],
                ['version_no' => '2.5.3', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 30, 'size_mb' => 86,
                    'changelog' => "### 2.5.3\n\n- 修复回款单汇率换算精度问题"],
                ['version_no' => '2.5.0', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 61, 'size_mb' => 84,
                    'changelog' => "### 2.5.0\n\n- 线索公海上线"],
            ]],
        ['key' => 'flatpress', 'name' => '轻压内容站', 'slug' => 'flatpress', 'category' => 'cms',
            'platform_category' => 'web', 'platform' => 'web', 'icon_index' => null, 'shot_index' => null,
            'summary' => '无数据库依赖的扁平文件 CMS，适合个人博客与文档站。',
            'description' => "## 功能特性\n\n- 内容以 Markdown 文件存储，天然支持 Git 版本管理\n"
                . "- 内置主题市场与插件机制\n- 单文件部署，最低 32MB 内存即可运行",
            'has_source_code' => 1, 'open_source_license' => 'MIT', 'dev_language' => 'PHP',
            'supported_languages' => '简体中文,English', 'developer' => 'linmo', 'audit_status' => 1,
            'audit_remark' => '通过。', 'audit_days_ago' => 11, 'is_featured' => 0, 'sort' => 70, 'status' => 1,
            'days_ago' => 13, 'view_count' => 3162,
            'website' => 'https://flatpress.example.com', 'demo_url' => 'https://demo.flatpress.example.com',
            'video_url' => '', 'dev_environment' => 'PHP 8.2+',
            'compile_guide' => '无需编译，解压后指向 `public/` 目录即可。',
            'source_usage_guide' => '将源码解压至站点根目录，浏览器访问 `/install.php` 完成初始化。',
            'disclaimer' => '扁平文件方案不适合高并发场景，日均 PV 超过 5 万请评估数据库方案。',
            'tags' => ['CMS', '博客', '扁平文件'],
            'versions' => [
                ['version_no' => '1.4.1', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 10, 'size_mb' => 5,
                    'changelog' => "### 1.4.1\n\n- 修复分页 URL 重复参数"],
            ]],
        ['key' => 'pending-dashboard', 'name' => '待审数据面板', 'slug' => 'pending-dashboard', 'category' => 'enterprise',
            'platform_category' => 'web', 'platform' => 'web', 'icon_index' => null, 'shot_index' => null,
            'summary' => '可拖拽配置的多数据源 BI 看板，支持 20 余种图表。',
            'description' => "## 说明\n\n本软件处于待审核状态，用于验证后台审核队列与用户中心的待审提示。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => 'TypeScript',
            'supported_languages' => '简体中文', 'developer' => 'pixel', 'audit_status' => 0,
            'audit_remark' => '', 'audit_days_ago' => null, 'is_featured' => 0, 'sort' => 50, 'status' => 1,
            'days_ago' => 1, 'view_count' => 0,
            'website' => 'https://pixel-studio.example.com/dashboard', 'demo_url' => '', 'video_url' => '',
            'tags' => ['数据可视化', 'BI'],
            'versions' => [
                ['version_no' => '1.0.0', 'audit_status' => 0, 'is_current' => 0, 'days_ago' => 1, 'size_mb' => 24,
                    'changelog' => "### 1.0.0\n\n- 首次提交审核"],
            ]],
        ['key' => 'cli-swiss-knife', 'name' => '命令行瑞士军刀', 'slug' => 'cli-swiss-knife', 'category' => 'cli',
            'platform_category' => 'other', 'platform' => 'other', 'icon_index' => null, 'shot_index' => null,
            'summary' => '集成 60 个常用命令的跨平台 CLI 工具集，单二进制分发。',
            'description' => "## 功能特性\n\n- 文件批处理、哈希校验、端口探测、JSON 格式化等 60 个子命令\n"
                . "- 单二进制，无运行时依赖，支持 Windows / Linux / macOS\n- 自动补全脚本内置\n\n## 开源协议\n\nBSD-3-Clause。",
            'has_source_code' => 1, 'open_source_license' => 'BSD-3-Clause', 'dev_language' => 'Go',
            'supported_languages' => '简体中文,English', 'developer' => 'linmo', 'audit_status' => 1,
            'audit_remark' => '通过。', 'audit_days_ago' => 5, 'is_featured' => 0, 'sort' => 65, 'status' => 1,
            'days_ago' => 6, 'view_count' => 1893,
            'website' => 'https://github.com/linmo-dev/cli-swiss-knife', 'demo_url' => '', 'video_url' => '',
            'dev_environment' => 'Go 1.22+',
            'compile_guide' => "```bash\ngo build -o knife ./cmd/knife\n```",
            'source_usage_guide' => '执行 `go run ./cmd/knife help` 查看全部子命令。',
            'disclaimer' => '端口探测类子命令请在授权范围内使用。',
            'tags' => ['CLI', 'Go', '跨平台'],
            'versions' => [
                ['version_no' => '0.6.0', 'audit_status' => 1, 'is_current' => 1, 'days_ago' => 5, 'size_mb' => 14,
                    'changelog' => "### 0.6.0\n\n- 新增 json diff 子命令"],
                ['version_no' => '0.5.0', 'audit_status' => 1, 'is_current' => 0, 'days_ago' => 24, 'size_mb' => 13,
                    'changelog' => "### 0.5.0\n\n- 支持 zsh 自动补全"],
            ]],
        ['key' => 'sample-dataset-cn', 'name' => '中文示例数据集', 'slug' => 'sample-dataset-cn', 'category' => 'datasets',
            'platform_category' => 'other', 'platform' => 'other', 'icon_index' => null, 'shot_index' => null,
            'summary' => '面向 NLP 入门的中文标注数据集，含情感分类与命名实体两类任务。',
            'description' => "## 数据集构成\n\n- 情感分类：24,000 条电商评论，正负样本各半\n"
                . "- 命名实体：8,600 条新闻语料，标注人名、地名、机构名\n\n## 说明\n\n平台收录资源，处于待审核状态。",
            'has_source_code' => 0, 'open_source_license' => '', 'dev_language' => '',
            'supported_languages' => '简体中文', 'developer' => null, 'audit_status' => 0,
            'audit_remark' => '', 'audit_days_ago' => null, 'is_featured' => 0, 'sort' => 40, 'status' => 1,
            'days_ago' => 2, 'view_count' => 0,
            'website' => '', 'demo_url' => '', 'video_url' => '',
            'tags' => ['数据集', 'NLP', '中文'],
            'versions' => [
                ['version_no' => '2026.09', 'audit_status' => 0, 'is_current' => 0, 'days_ago' => 2, 'size_mb' => 156,
                    'changelog' => "### 2026.09\n\n- 首次发布"],
            ]],
    ];

    /** 举报：report_type 1-侵权 2-恶意软件 3-虚假信息 4-违规内容；handle_status 0-待处理 1-处理中 2-已处理 3-不成立 */
    private const REPORTS = [
        ['key' => 'r1', 'user_index' => 9, 'software' => 'apollo-installer', 'report_type' => 2,
            'title' => '安装包疑似捆绑恶意推广程序',
            'description' => '安装后自动下载并静默安装了三款未声明的推广应用，且卸载后仍残留后台服务。',
            'evidence' => ['安装过程录屏：/uploads/test-screenshots/shot25.png', '残留服务名：ApolloPushSvc'],
            'handle_status' => 0, 'penalty_level' => 0, 'handle_remark' => null, 'handle_admin' => null,
            'handle_days_ago' => null, 'days_ago' => 2],
        ['key' => 'r2', 'user_index' => 10, 'software' => 'legacy-archiver', 'report_type' => 1,
            'title' => '涉嫌抄袭已下架的同名软件界面与代码',
            'description' => '该软件主界面与 2024 年已停更的同名产品高度一致，怀疑直接反编译后二次打包。',
            'evidence' => ['对比截图：/uploads/test-screenshots/shot14.png'],
            'handle_status' => 1, 'penalty_level' => 0, 'handle_remark' => '已联系原权利方取证，等待补充材料。',
            'handle_admin' => 0, 'handle_days_ago' => 4, 'days_ago' => 6],
        ['key' => 'r3', 'user_index' => 11, 'software' => 'legacy-archiver', 'report_type' => 4,
            'title' => '安装引导页存在诱导性违规内容',
            'description' => '安装过程中弹出与软件功能无关的诱导性广告页面，内容涉及违规推广。',
            'evidence' => ['违规页面截图：/uploads/test-screenshots/shot13.png', '出现版本：5.9.0'],
            'handle_status' => 2, 'penalty_level' => 3,
            'handle_remark' => '举报属实，已对软件执行下架处理，并对开发者账号予以禁用。',
            'handle_admin' => 1, 'handle_days_ago' => 9, 'days_ago' => 11],
        ['key' => 'r4', 'user_index' => 12, 'software' => 'pixel-tuner', 'report_type' => 3,
            'title' => '宣传的压缩率与实际不符',
            'description' => '详情页宣称体积平均下降 65%，实测同等参数下仅下降约 30%，涉嫌虚假宣传。',
            'evidence' => ['实测记录：/uploads/test-screenshots/shot11.png'],
            'handle_status' => 3, 'penalty_level' => 0,
            'handle_remark' => '经复核，宣传数据基于 WebP 极限压缩档位，普通档位确有差异，'
                . '已要求开发者补充说明，举报不成立。',
            'handle_admin' => 0, 'handle_days_ago' => 15, 'days_ago' => 18],
        ['key' => 'r5', 'user_index' => 13, 'software' => 'snippet-keeper', 'report_type' => 1,
            'title' => '图标疑似使用未授权的第三方素材',
            'description' => '软件图标与某商业图标库中的作品高度相似，怀疑未取得商用授权。',
            'evidence' => ['素材来源链接：https://iconfinder.example.com/xxx'],
            'handle_status' => 0, 'penalty_level' => 0, 'handle_remark' => null, 'handle_admin' => null,
            'handle_days_ago' => null, 'days_ago' => 1],
        ['key' => 'r6', 'user_index' => 14, 'software' => 'open-crm', 'report_type' => 3,
            'title' => '演示站数据为伪造，功能实际不可用',
            'description' => '演示站的业绩排行榜数据疑似硬编码，切换时间范围后数值不变。',
            'evidence' => ['对比截图：/uploads/test-screenshots/shot02.png'],
            'handle_status' => 2, 'penalty_level' => 1,
            'handle_remark' => '部分属实，演示站确实使用了静态数据。已要求开发者在详情页显著标注演示数据说明。',
            'handle_admin' => 1, 'handle_days_ago' => 8, 'days_ago' => 10],
    ];

    /** 申诉：review_admin 必须与该举报的 handle_admin 不同（回避原则） */
    private const APPEALS = [
        ['report' => 'r3', 'user_index' => 2, 'title' => '关于违规内容举报的申诉说明',
            'description' => '违规页面系第三方推广 SDK 自行弹出，我方已在 5.9.1 内测版中移除该 SDK，'
                . '恳请恢复上架并给予整改期。',
            'evidence' => ['SDK 移除提交记录：https://github.example.com/commit/abc123'],
            'review_status' => 0, 'review_remark' => null, 'review_admin' => null, 'review_days_ago' => null,
            'days_ago' => 7],
        ['report' => 'r4', 'user_index' => 1, 'title' => '关于虚假信息举报不成立的复议申请',
            'description' => '我方接受举报不成立的结论，但希望在详情页补充压缩率适用条件的说明后，'
                . '一并撤销本次举报对信用分的扣减。',
            'evidence' => ['详情页修改稿：/uploads/test-screenshots/shot10.png'],
            'review_status' => 1, 'review_remark' => '申诉成立，已撤销信用分扣减，详情页说明已核验。',
            'review_admin' => 1, 'review_days_ago' => 12, 'days_ago' => 14],
        ['report' => 'r6', 'user_index' => 3, 'title' => '关于演示站数据的申诉',
            'description' => '演示站为只读环境，静态数据属于常规做法，处罚等级过高，申请下调。',
            'evidence' => ['同类平台演示站说明截图'],
            'review_status' => 2, 'review_remark' => '申诉驳回。演示环境亦应保证数据可交互，维持原处罚等级。',
            'review_admin' => 0, 'review_days_ago' => 6, 'days_ago' => 9],
    ];

    /** 友情链接 */
    private const FRIEND_LINKS = [
        ['name' => 'CMSPRO 官网', 'url' => 'https://www.cmspro.cn', 'logo_index' => 21,
            'description' => '模块化 PHP 应用框架与本应用的运行基座', 'sort' => 100, 'status' => 1],
        ['name' => '开源中国', 'url' => 'https://www.oschina.net', 'logo_index' => null,
            'description' => '中文开源技术交流社区', 'sort' => 90, 'status' => 1],
        ['name' => '少数派', 'url' => 'https://sspai.com', 'logo_index' => null,
            'description' => '高效工作与品质生活数字指南', 'sort' => 80, 'status' => 1],
        ['name' => 'V2EX', 'url' => 'https://www.v2ex.com', 'logo_index' => 22,
            'description' => '关于分享和探索的地方', 'sort' => 70, 'status' => 1],
        ['name' => '已停用示例友链', 'url' => 'https://disabled.example.com', 'logo_index' => null,
            'description' => '禁用状态友链，用于验证前台仅展示启用项', 'sort' => 10, 'status' => 0],
    ];

    /** 收藏：software + user_index 组合受唯一约束保护，模板内不得重复 */
    private const FAVORITES = [
        ['software' => 'boxmark', 'user_index' => 5], ['software' => 'boxmark', 'user_index' => 6],
        ['software' => 'boxmark', 'user_index' => 7], ['software' => 'snippet-keeper', 'user_index' => 5],
        ['software' => 'snippet-keeper', 'user_index' => 8], ['software' => 'pixel-tuner', 'user_index' => 6],
        ['software' => 'pocket-notes', 'user_index' => 9], ['software' => 'pocket-notes', 'user_index' => 10],
        ['software' => 'pocket-notes', 'user_index' => 11], ['software' => 'chat-ring', 'user_index' => 7],
        ['software' => 'open-crm', 'user_index' => 5], ['software' => 'open-crm', 'user_index' => 12],
        ['software' => 'open-crm', 'user_index' => 13], ['software' => 'open-crm', 'user_index' => 14],
        ['software' => 'flatpress', 'user_index' => 8], ['software' => 'cli-swiss-knife', 'user_index' => 9],
    ];

    /** 评分：score 取值 1~5，software + user_index 组合受唯一约束保护 */
    private const RATINGS = [
        ['software' => 'boxmark', 'user_index' => 5, 'score' => 5],
        ['software' => 'boxmark', 'user_index' => 6, 'score' => 4],
        ['software' => 'boxmark', 'user_index' => 7, 'score' => 5],
        ['software' => 'snippet-keeper', 'user_index' => 5, 'score' => 5],
        ['software' => 'snippet-keeper', 'user_index' => 8, 'score' => 4],
        ['software' => 'pixel-tuner', 'user_index' => 6, 'score' => 3],
        ['software' => 'pocket-notes', 'user_index' => 9, 'score' => 5],
        ['software' => 'pocket-notes', 'user_index' => 10, 'score' => 4],
        ['software' => 'pocket-notes', 'user_index' => 11, 'score' => 4],
        ['software' => 'chat-ring', 'user_index' => 7, 'score' => 4],
        ['software' => 'open-crm', 'user_index' => 5, 'score' => 5],
        ['software' => 'open-crm', 'user_index' => 12, 'score' => 5],
        ['software' => 'open-crm', 'user_index' => 13, 'score' => 4],
        ['software' => 'open-crm', 'user_index' => 14, 'score' => 3],
        ['software' => 'flatpress', 'user_index' => 8, 'score' => 4],
        ['software' => 'cli-swiss-knife', 'user_index' => 9, 'score' => 5],
        ['software' => 'legacy-archiver', 'user_index' => 11, 'score' => 1],
        ['software' => 'apollo-installer', 'user_index' => 10, 'score' => 1],
    ];

    /** 评论：parent_index 指向同一软件顶级评论列表中的下标，null 表示顶级评论 */
    private const COMMENTS = [
        ['software' => 'boxmark', 'user_index' => 5, 'parent_index' => null, 'status' => 1, 'days_ago' => 20,
            'content' => '同步速度很快，标签体系比浏览器自带书签清晰太多，重度用户表示离不开。'],
        ['software' => 'boxmark', 'user_index' => 6, 'parent_index' => 0, 'status' => 1, 'days_ago' => 19,
            'content' => '同感，不过希望下个版本能支持标签分组导出。'],
        ['software' => 'boxmark', 'user_index' => 7, 'parent_index' => null, 'status' => 1, 'days_ago' => 12,
            'content' => 'WebDAV 同步偶尔冲突，合并逻辑可以更透明一些。'],
        ['software' => 'snippet-keeper', 'user_index' => 5, 'parent_index' => null, 'status' => 1, 'days_ago' => 15,
            'content' => '全局快捷键唤起 + 参数占位符，效率直接翻倍，MIT 协议也很友好。'],
        ['software' => 'snippet-keeper', 'user_index' => 8, 'parent_index' => 0, 'status' => 1, 'days_ago' => 14,
            'content' => '请问占位符支持默认值语法吗？文档里没找到说明。'],
        ['software' => 'snippet-keeper', 'user_index' => 5, 'parent_index' => 1, 'status' => 1, 'days_ago' => 13,
            'content' => '1.8.0 起支持 `${1:默认值}` 写法，更新后即可使用。'],
        ['software' => 'pixel-tuner', 'user_index' => 6, 'parent_index' => null, 'status' => 1, 'days_ago' => 9,
            'content' => '批处理队列能暂停续传这点很实用，导出 AVIF 速度也够快。'],
        ['software' => 'pixel-tuner', 'user_index' => 12, 'parent_index' => null, 'status' => 0, 'days_ago' => 8,
            'content' => '（该评论因含外链广告已被管理员隐藏，用于验证 status=0 的前台过滤）'],
        ['software' => 'pocket-notes', 'user_index' => 9, 'parent_index' => null, 'status' => 1, 'days_ago' => 7,
            'content' => '离线优先这点太重要了，地铁里记笔记完全不受影响。'],
        ['software' => 'pocket-notes', 'user_index' => 10, 'parent_index' => 0, 'status' => 1, 'days_ago' => 6,
            'content' => '录音转写准确率如何？专业术语多不多错？'],
        ['software' => 'chat-ring', 'user_index' => 7, 'parent_index' => null, 'status' => 1, 'days_ago' => 5,
            'content' => '自托管部署文档写得很细，Docker Compose 一把梭十分钟就跑起来了。'],
        ['software' => 'open-crm', 'user_index' => 5, 'parent_index' => null, 'status' => 1, 'days_ago' => 10,
            'content' => '字段级权限是刚需，之前用的商业 CRM 要额外付费才给。'],
        ['software' => 'open-crm', 'user_index' => 13, 'parent_index' => 0, 'status' => 1, 'days_ago' => 9,
            'content' => '同问，销售漏斗的自定义阶段能否支持拖拽排序？'],
        ['software' => 'flatpress', 'user_index' => 8, 'parent_index' => null, 'status' => 1, 'days_ago' => 4,
            'content' => '扁平文件 + Git 管理内容的组合非常舒服，迁移站点只要 rsync。'],
        ['software' => 'cli-swiss-knife', 'user_index' => 9, 'parent_index' => null, 'status' => 1, 'days_ago' => 3,
            'content' => '单二进制无依赖，扔进容器里就能用，json diff 子命令很惊喜。'],
        ['software' => 'legacy-archiver', 'user_index' => 11, 'parent_index' => null, 'status' => 1, 'days_ago' => 11,
            'content' => '安装时确实弹了推广页，已卸载，建议大家谨慎下载。'],
        ['software' => 'apollo-installer', 'user_index' => 10, 'parent_index' => null, 'status' => 1, 'days_ago' => 2,
            'content' => '静默安装了三个推广应用，已提交举报。'],
    ];

    /** 下载日志：user_index 为 null 表示未登录（user_id=0），type 1-成品 2-源码 */
    private const DOWNLOADS = [
        ['software' => 'boxmark', 'version_index' => 0, 'user_index' => 5, 'type' => 1, 'days_ago' => 1],
        ['software' => 'boxmark', 'version_index' => 0, 'user_index' => null, 'type' => 1, 'days_ago' => 1],
        ['software' => 'boxmark', 'version_index' => 0, 'user_index' => 6, 'type' => 1, 'days_ago' => 2],
        ['software' => 'boxmark', 'version_index' => 1, 'user_index' => 7, 'type' => 1, 'days_ago' => 9],
        ['software' => 'boxmark', 'version_index' => 1, 'user_index' => null, 'type' => 1, 'days_ago' => 12],
        ['software' => 'snippet-keeper', 'version_index' => 0, 'user_index' => 5, 'type' => 1, 'days_ago' => 2],
        ['software' => 'snippet-keeper', 'version_index' => 0, 'user_index' => 8, 'type' => 2, 'days_ago' => 2],
        ['software' => 'snippet-keeper', 'version_index' => 0, 'user_index' => null, 'type' => 2, 'days_ago' => 3],
        ['software' => 'snippet-keeper', 'version_index' => 1, 'user_index' => 9, 'type' => 1, 'days_ago' => 20],
        ['software' => 'pixel-tuner', 'version_index' => 0, 'user_index' => 6, 'type' => 1, 'days_ago' => 4],
        ['software' => 'pixel-tuner', 'version_index' => 0, 'user_index' => null, 'type' => 1, 'days_ago' => 6],
        ['software' => 'pocket-notes', 'version_index' => 0, 'user_index' => 9, 'type' => 1, 'days_ago' => 1],
        ['software' => 'pocket-notes', 'version_index' => 0, 'user_index' => 10, 'type' => 1, 'days_ago' => 1],
        ['software' => 'pocket-notes', 'version_index' => 0, 'user_index' => null, 'type' => 1, 'days_ago' => 2],
        ['software' => 'pocket-notes', 'version_index' => 1, 'user_index' => 11, 'type' => 1, 'days_ago' => 18],
        ['software' => 'chat-ring', 'version_index' => 0, 'user_index' => 7, 'type' => 1, 'days_ago' => 3],
        ['software' => 'chat-ring', 'version_index' => 0, 'user_index' => 7, 'type' => 2, 'days_ago' => 3],
        ['software' => 'chat-ring', 'version_index' => 0, 'user_index' => null, 'type' => 2, 'days_ago' => 4],
        ['software' => 'open-crm', 'version_index' => 0, 'user_index' => 5, 'type' => 1, 'days_ago' => 1],
        ['software' => 'open-crm', 'version_index' => 0, 'user_index' => 12, 'type' => 2, 'days_ago' => 1],
        ['software' => 'open-crm', 'version_index' => 0, 'user_index' => null, 'type' => 1, 'days_ago' => 2],
        ['software' => 'open-crm', 'version_index' => 1, 'user_index' => 13, 'type' => 1, 'days_ago' => 15],
        ['software' => 'open-crm', 'version_index' => 2, 'user_index' => 14, 'type' => 1, 'days_ago' => 40],
        ['software' => 'flatpress', 'version_index' => 0, 'user_index' => 8, 'type' => 2, 'days_ago' => 5],
        ['software' => 'flatpress', 'version_index' => 0, 'user_index' => null, 'type' => 1, 'days_ago' => 7],
        ['software' => 'cli-swiss-knife', 'version_index' => 0, 'user_index' => 9, 'type' => 1, 'days_ago' => 2],
        ['software' => 'cli-swiss-knife', 'version_index' => 0, 'user_index' => null, 'type' => 2, 'days_ago' => 3],
        ['software' => 'legacy-archiver', 'version_index' => 0, 'user_index' => 11, 'type' => 1, 'days_ago' => 10],
    ];

    /** 通知：user_index 为 null 表示全体公告（user_id=0），related 为软件 key 或 null */
    private const NOTIFICATIONS = [
        ['user_index' => null, 'type' => Notification::TYPE_ANNOUNCEMENT, 'title' => '盒码平台正式上线公告',
            'content' => '盒码软件分发平台已正式上线，欢迎开发者入驻并提交软件。'
                . '平台对所有安装包执行安全扫描，请放心下载。',
            'related_type' => null, 'related' => null, 'is_read' => 0, 'days_ago' => 30],
        ['user_index' => null, 'type' => Notification::TYPE_ANNOUNCEMENT, 'title' => '关于规范软件详情页描述的说明',
            'content' => '近期收到多起虚假信息举报，请各开发者如实描述软件功能与性能指标，'
                . '演示环境须显著标注数据来源。违规者将按平台规则处罚。',
            'related_type' => null, 'related' => null, 'is_read' => 0, 'days_ago' => 6],
        ['user_index' => 0, 'type' => Notification::TYPE_AUDIT, 'title' => '软件审核结果通知',
            'content' => '您提交的《代码片段管家》1.8.0 已通过审核，现已在前台公开展示。',
            'related_type' => 'software', 'related' => 'snippet-keeper', 'is_read' => 1, 'days_ago' => 40],
        ['user_index' => 1, 'type' => Notification::TYPE_AUDIT, 'title' => '软件审核结果通知',
            'content' => '您提交的《像素调色师》3.1.0 已通过审核。',
            'related_type' => 'software', 'related' => 'pixel-tuner', 'is_read' => 1, 'days_ago' => 33],
        ['user_index' => 1, 'type' => Notification::TYPE_AUDIT, 'title' => '软件审核结果通知',
            'content' => '您提交的《待审数据面板》1.0.0 审核未通过，原因：安装包内检测到未声明的推广 SDK。',
            'related_type' => 'software', 'related' => 'pending-dashboard', 'is_read' => 0, 'days_ago' => 1],
        ['user_index' => 2, 'type' => Notification::TYPE_VERSION_TAKEDOWN, 'title' => '版本下架通知',
            'content' => '您的软件《归档压缩工具》5.9.0 因违规内容举报成立已被下架，'
                . '如有异议可在用户中心提交申诉。',
            'related_type' => 'version', 'related' => 'legacy-archiver', 'is_read' => 0, 'days_ago' => 9],
        ['user_index' => 0, 'type' => Notification::TYPE_UPDATE, 'title' => '软件版本更新提醒',
            'content' => '您收藏的《盒码标记》发布了新版本 2.3.1，主要修复同步冲突时标签丢失的问题。',
            'related_type' => 'version', 'related' => 'boxmark', 'is_read' => 0, 'days_ago' => 3],
        ['user_index' => 1, 'type' => Notification::TYPE_COMMENT_REPLY, 'title' => '收到新的评论回复',
            'content' => '用户在《像素调色师》下回复了您的评论：请问批处理队列支持断点续传吗？',
            'related_type' => 'comments', 'related' => 'pixel-tuner', 'is_read' => 0, 'days_ago' => 2],
        ['user_index' => 3, 'type' => Notification::TYPE_REPORT, 'title' => '举报处理结果通知',
            'content' => '您提交的关于《开源客户管家》的举报已处理完毕，处理结论：部分属实，'
                . '已要求开发者补充演示数据说明。',
            'related_type' => 'report', 'related' => 'open-crm', 'is_read' => 1, 'days_ago' => 8],
        ['user_index' => 4, 'type' => Notification::TYPE_DEV_APPLY, 'title' => '开发者入驻审核结果',
            'content' => '恭喜！您的开发者入驻申请已通过审核，现在可以在用户中心提交软件了。',
            'related_type' => 'developer', 'related' => null, 'is_read' => 1, 'days_ago' => 16],
        ['user_index' => 8, 'type' => Notification::TYPE_DEV_APPLY, 'title' => '开发者入驻审核结果',
            'content' => '很遗憾，您的开发者入驻申请未通过审核，原因：营业执照号缺失，'
                . '无法完成企业主体核验，请补齐后重新提交。',
            'related_type' => 'developer', 'related' => null, 'is_read' => 0, 'days_ago' => 22],
        ['user_index' => 5, 'type' => Notification::TYPE_UPDATE, 'title' => '软件版本更新提醒',
            'content' => '您收藏的《开源客户管家》发布了新版本 2.6.0，新增字段级权限控制。',
            'related_type' => 'version', 'related' => 'open-crm', 'is_read' => 0, 'days_ago' => 4],
        ['user_index' => 7, 'type' => Notification::TYPE_COMMENT_REPLY, 'title' => '收到新的评论回复',
            'content' => '用户在《环聊》下回复了您的评论：自托管版本支持多节点集群部署吗？',
            'related_type' => 'comments', 'related' => 'chat-ring', 'is_read' => 0, 'days_ago' => 1],
    ];

    /** 通知偏好：prefs 的键为 Notification::TYPE_* 常量值 */
    private const NOTIFICATION_PREFS = [
        ['user_index' => 0, 'prefs' => [1 => true, 2 => true, 3 => true, 4 => true, 5 => true, 6 => true, 7 => false],
            'email_notify' => 1],
        ['user_index' => 1, 'prefs' => [1 => true, 2 => false, 3 => true, 4 => true, 5 => true, 6 => true, 7 => true],
            'email_notify' => 1],
        ['user_index' => 2, 'prefs' => [1 => true, 2 => false, 3 => false, 4 => false, 5 => true, 6 => false, 7 => true],
            'email_notify' => 0],
        ['user_index' => 5, 'prefs' => [1 => true, 2 => true, 3 => true, 4 => true, 5 => true, 6 => true, 7 => true],
            'email_notify' => 0],
    ];

    /** 安全扫描：engine virustotal/clamonav/no_scanner；result clean/low_risk/high_risk/unknown */
    private const SECURITY_SCANS = [
        ['software' => 'boxmark', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 72, 'days_ago' => 3,
            'message' => '未发现威胁'],
        ['software' => 'boxmark', 'version_index' => 1, 'engine' => 'virustotal', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 71, 'days_ago' => 21,
            'message' => '未发现威胁'],
        ['software' => 'snippet-keeper', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 72, 'days_ago' => 6,
            'message' => '未发现威胁'],
        ['software' => 'pixel-tuner', 'version_index' => 0, 'engine' => 'clamonav', 'result' => 'low_risk',
            'positives' => 1, 'total_engines' => 1, 'days_ago' => 12,
            'message' => 'ClamAV 检出 Win.Adware.Agent-1，经人工复核为压缩库误报，予以放行'],
        ['software' => 'legacy-archiver', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'high_risk',
            'positives' => 34, 'total_engines' => 72, 'days_ago' => 9,
            'message' => '多引擎检出 Trojan.Downloader / Adware.Bundle，已触发下架流程'],
        ['software' => 'apollo-installer', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'high_risk',
            'positives' => 19, 'total_engines' => 70, 'days_ago' => 8,
            'message' => '检出未声明的推广 SDK 与静默安装行为'],
        ['software' => 'pocket-notes', 'version_index' => 0, 'engine' => 'no_scanner', 'result' => 'unknown',
            'positives' => 0, 'total_engines' => 0, 'days_ago' => 2,
            'message' => '平台未配置扫描引擎，本次未执行安全扫描'],
        ['software' => 'open-crm', 'version_index' => 0, 'engine' => 'clamonav', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 1, 'days_ago' => 4,
            'message' => '未发现威胁'],
        ['software' => 'chat-ring', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 72, 'days_ago' => 5,
            'message' => '未发现威胁'],
        ['software' => 'flatpress', 'version_index' => 0, 'engine' => 'clamonav', 'result' => 'clean',
            'positives' => 0, 'total_engines' => 1, 'days_ago' => 10,
            'message' => '未发现威胁'],
        ['software' => 'cli-swiss-knife', 'version_index' => 0, 'engine' => 'virustotal', 'result' => 'low_risk',
            'positives' => 2, 'total_engines' => 72, 'days_ago' => 5,
            'message' => '2 个引擎将 Go 静态编译产物标记为可疑，属常见误报'],
        ['software' => 'pending-dashboard', 'version_index' => 0, 'engine' => 'no_scanner', 'result' => 'unknown',
            'positives' => 0, 'total_engines' => 0, 'days_ago' => 1,
            'message' => '待审核软件尚未触发扫描任务'],
    ];

    /** 演示用 IP 池 */
    private const IPS = [
        '120.36.148.21', '223.104.63.118', '182.92.7.55', '116.25.140.9', '113.87.162.44',
        '60.12.178.203', '171.113.66.8', '218.75.39.172', '123.138.52.96', '36.110.147.61',
    ];

    /** 演示用 User-Agent 池 */
    private const USER_AGENTS = [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15',
        'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Mobile Safari/537.36',
        'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1',
        'curl/8.7.1',
    ];

    /** @var int[] 启用前台用户 ID 列表 */
    private array $userIds = [];

    /** @var int[] 管理员 ID 列表 */
    private array $adminIds = [];

    /** @var array<string,int> 分类 key => ID */
    private array $categoryIds = [];

    /** @var array<string,int> 开发者 key => ID */
    private array $developerIds = [];

    /** @var array<string,int> 软件 key => ID */
    private array $softwareIds = [];

    /** @var array<string,int[]> 软件 key => 版本 ID 列表（与模板 versions 下标一致） */
    private array $versionIds = [];

    /** @var array<string,int> 举报 key => ID */
    private array $reportIds = [];

    /** @var array<string,int[]> 软件 key => 顶级评论 ID 列表 */
    private array $topCommentIds = [];

    public function handle(): int
    {
        $this->info('开始填充盒码演示数据...');

        if (! $this->checkPrerequisites()) {
            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            $this->clearData();
        }

        try {
            DB::transaction(function () {
                $this->seedCategories();
                $this->seedDevelopers();
                $this->seedDeveloperApplications();
                $this->seedSoftware();
                $this->seedInteractions();
                $this->seedReports();
                $this->seedFriendLinks();
                $this->seedNotifications();
                $this->seedSecurityScans();
                $this->syncCounters();
            });
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info('盒码演示数据填充完成！');
        $this->clearAppCache();
        $this->printSummary();

        return self::SUCCESS;
    }

    /**
     * 前置检查：业务表齐备、启用用户与管理员数量足够
     */
    private function checkPrerequisites(): bool
    {
        foreach (self::TABLES_DESC as $table) {
            if (! Schema::hasTable($table)) {
                $this->error("数据表不存在：{$table}，请先完成盒码应用安装。");

                return false;
            }
        }

        $this->userIds = DB::table('users')->where('status', 1)->orderBy('id')->pluck('id')->all();
        if (count($this->userIds) < self::MIN_USERS) {
            $this->error(sprintf('启用状态的前台用户不足，至少需要 %d 个，当前 %d 个。',
                self::MIN_USERS, count($this->userIds)));

            return false;
        }

        $this->adminIds = DB::table('admin_users')->orderBy('id')->pluck('id')->all();
        if (count($this->adminIds) < 2) {
            $this->error('管理员账号不足，至少需要 2 个（申诉审核人须回避原举报处理人）。');

            return false;
        }

        // 下载链路依赖 public/storage 符号链接，缺失时数据仍可填充，仅前台下载会 404
        if (! file_exists(public_path('storage'))) {
            $this->warn('未检测到 public/storage 符号链接，安装包下载将返回 404。');
            $this->warn('请执行：php artisan storage:link');
        }

        $this->info(sprintf('前置检查通过：用户 %d 个，管理员 %d 个', count($this->userIds), count($this->adminIds)));

        return true;
    }

    /**
     * 清空全部业务表（按外键依赖倒序 truncate，自增 ID 一并重置）
     */
    private function clearData(): void
    {
        $this->info('清空已有数据...');

        foreach (self::TABLES_DESC as $table) {
            DB::table($table)->truncate();
            $this->line('  已清空: ' . $table);
        }
    }

    /**
     * 填充分类树（按名称补齐，幂等）
     */
    private function seedCategories(): void
    {
        if (Category::count() > 0) {
            $this->line('  分类：已有数据，跳过填充');
            $this->refreshCategoryIds();

            return;
        }

        // 两轮插入：先建一级分类拿到 ID，再建二级分类挂 parent_id
        foreach ([null, 'parent'] as $round) {
            foreach (self::CATEGORIES as $item) {
                if (($round === null) === ($item['parent'] === null)) {
                    $this->createCategory($item);
                }
            }
        }

        $this->refreshCategoryIds();
        $this->line(sprintf('  分类：新增 %d 条（含 1 条禁用）', Category::count()));
    }

    private function createCategory(array $item): void
    {
        Category::create([
            'parent_id' => $item['parent'] === null ? 0 : ($this->categoryIds[$item['parent']] ?? 0),
            'name' => $item['name'],
            'slug' => $item['slug'],
            'platform' => $item['platform'],
            'icon' => $item['icon'],
            'description' => $item['description'],
            'sort' => $item['sort'],
            'status' => $item['status'],
        ]);

        $this->categoryIds[$item['key']] = Category::where('slug', $item['slug'])->value('id');
    }

    private function refreshCategoryIds(): void
    {
        $this->categoryIds = [];
        foreach (self::CATEGORIES as $item) {
            $id = Category::where('slug', $item['slug'])->where('name', $item['name'])->value('id');
            if ($id !== null) {
                $this->categoryIds[$item['key']] = (int) $id;
            }
        }
    }

    /**
     * 填充开发者（按 identifier 幂等）
     */
    private function seedDevelopers(): void
    {
        if (Developer::count() > 0) {
            $this->line('  开发者：已有数据，跳过填充');
            $this->refreshDeveloperIds();

            return;
        }

        foreach (self::DEVELOPERS as $index => $item) {
            $developer = Developer::create([
                'user_id' => $this->userId($item['user_index']),
                'identifier' => $item['identifier'],
                'name' => $item['name'],
                'type' => $item['type'],
                'avatar' => $this->image($item['avatar_index']),
                'slogan' => $item['slogan'],
                'introduction' => $item['introduction'],
                'website' => $item['website'],
                'email' => $item['email'],
                'wechat' => $item['wechat'],
                'github' => $item['github'],
                'enterprise_name' => $item['enterprise_name'],
                'enterprise_license' => $item['enterprise_license'],
                'real_name' => $item['real_name'],
                'id_card' => $item['id_card'],
                'software_count' => 0,
                'total_downloads' => 0,
                'status' => $item['status'],
            ]);
            $this->backdate($developer, 70 - $index * 5);
            $this->developerIds[$item['key']] = $developer->id;
        }

        $this->line(sprintf('  开发者：新增 %d 个（个人 3 / 企业 2，含 1 个禁用）', count($this->developerIds)));
    }

    private function refreshDeveloperIds(): void
    {
        $this->developerIds = [];
        foreach (self::DEVELOPERS as $item) {
            $id = Developer::where('identifier', $item['identifier'])->value('id');
            if ($id !== null) {
                $this->developerIds[$item['key']] = (int) $id;
            }
        }
    }

    /**
     * 填充开发者入驻申请（按 identifier 幂等）
     */
    private function seedDeveloperApplications(): void
    {
        if (DeveloperApplication::count() > 0) {
            $this->line('  入驻申请：已有数据，跳过填充');

            return;
        }

        foreach (self::DEVELOPER_APPLICATIONS as $item) {
            $application = DeveloperApplication::create([
                'user_id' => $this->userId($item['user_index']),
                'type' => $item['type'],
                'identifier' => $item['identifier'],
                'name' => $item['name'],
                'slogan' => $item['slogan'],
                'introduction' => $item['introduction'],
                'website' => $item['website'],
                'email' => $item['email'],
                'wechat' => $item['wechat'],
                'github' => $item['github'],
                'enterprise_name' => $item['enterprise_name'],
                'enterprise_license' => $item['enterprise_license'],
                'real_name' => $item['real_name'],
                'id_card' => $item['id_card'],
                'expertise_areas' => $item['expertise_areas'],
                'representative_works' => $item['representative_works'],
                'review_status' => $item['review_status'],
                'review_remark' => $item['review_remark'],
                'review_user_id' => $this->adminId($item['review_admin']),
                'review_time' => $item['review_days_ago'] === null ? null : $this->time($item['review_days_ago']),
            ]);
            $this->backdate($application, $item['days_ago']);
        }

        $this->line(sprintf('  入驻申请：新增 %d 条（待审 2 / 通过 1 / 驳回 1）', DeveloperApplication::count()));
    }

    /**
     * 填充软件及其版本、截图、标签
     */
    private function seedSoftware(): void
    {
        if (Software::count() > 0) {
            $this->line('  软件：已有数据，跳过填充');
            $this->refreshSoftwareIds();

            return;
        }

        foreach (array_merge(self::SOFTWARE_A, self::SOFTWARE_B) as $item) {
            $softwareId = $this->createSoftware($item);
            $this->createVersions($softwareId, $item);
            $this->createScreenshots($softwareId, $item);
            $this->createTags($softwareId, $item);
        }

        $this->line(sprintf('  软件：新增 %d 个（通过 9 / 待审 2 / 驳回 1 / 下架 1）', count($this->softwareIds)));
        $this->line(sprintf('  版本：%d 个，截图：%d 张，标签：%d 个',
            SoftwareVersion::count(), SoftwareScreenshot::count(), SoftwareTag::count()));
    }

    private function createSoftware(array $item): int
    {
        $software = Software::create([
            'name' => $item['name'],
            'slug' => $item['slug'],
            'category_id' => $this->categoryIds[$item['category']] ?? 0,
            'platform_category_id' => $this->categoryIds[$item['platform_category']] ?? 0,
            'platform' => $item['platform'],
            'icon' => $this->image($item['icon_index']),
            'summary' => $item['summary'],
            'description' => $item['description'],
            'has_source_code' => $item['has_source_code'],
            'open_source_license' => $item['open_source_license'],
            'dev_environment' => $item['dev_environment'] ?? '',
            'compile_guide' => $item['compile_guide'] ?? null,
            'source_usage_guide' => $item['source_usage_guide'] ?? null,
            'disclaimer' => $item['disclaimer'] ?? null,
            'website' => $item['website'],
            'demo_url' => $item['demo_url'],
            'video_url' => $item['video_url'],
            'supported_languages' => $item['supported_languages'],
            'dev_language' => $item['dev_language'],
            'view_count' => $item['view_count'],
            'developer_id' => $item['developer'] === null ? 0 : ($this->developerIds[$item['developer']] ?? 0),
            'audit_status' => $item['audit_status'],
            'audit_remark' => $item['audit_remark'],
            'audit_user_id' => $item['audit_status'] === 0 ? 0 : $this->adminId(0),
            'audit_time' => $item['audit_days_ago'] === null ? null : $this->time($item['audit_days_ago']),
            'status' => $item['status'],
            'is_featured' => $item['is_featured'],
            'sort' => $item['sort'],
            'seo_title' => $item['name'] . ' - ' . $item['summary'],
            'seo_keywords' => implode(',', $item['tags']),
            'seo_description' => mb_substr($item['summary'], 0, 120),
        ]);
        $this->backdate($software, $item['days_ago']);

        $this->softwareIds[$item['key']] = $software->id;
        $this->versionIds[$item['key']] = [];

        return $software->id;
    }

    private function createVersions(int $softwareId, array $item): void
    {
        foreach ($item['versions'] as $index => $version) {
            $fileBase   = self::FILE_DIR . '/' . $item['slug'] . '/' . $version['version_no'];
            $fileName   = $item['slug'] . '-' . $version['version_no'] . '.zip';
            $sourceName = 'source-' . $fileName;

            // 落库路径带 /storage/ 前缀，与 handleUpload() 的返回值口径一致
            $filePath   = self::FILE_URL_PREFIX . $fileBase . '/' . $fileName;
            $sourcePath = $item['has_source_code'] ? self::FILE_URL_PREFIX . $fileBase . '/' . $sourceName : '';

            // 生成占位文件，使 downloadFile() 的 file_exists 校验通过，并取真实哈希落库
            $hash       = $this->createDemoFile($filePath, $item['slug'], $version['version_no'], '安装包');
            $sourceHash = $sourcePath === ''
                ? ''
                : $this->createDemoFile($sourcePath, $item['slug'], $version['version_no'], '源码包');

            $record = SoftwareVersion::create([
                'software_id' => $softwareId,
                'version_no' => $version['version_no'],
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_size' => $version['size_mb'] * 1024 * 1024,
                'file_hash' => $hash,
                'source_file_path' => $sourcePath,
                'source_file_name' => $sourcePath === '' ? '' : $sourceName,
                'source_file_size' => $sourcePath === '' ? 0 : (int) ($version['size_mb'] * 0.4) * 1024 * 1024,
                'source_file_hash' => $sourceHash,
                'changelog' => $version['changelog'],
                'audit_status' => $version['audit_status'],
                'audit_remark' => $version['audit_status'] === 1 ? '审核通过' : '',
                'audit_user_id' => $version['audit_status'] === 0 ? 0 : $this->adminId(0),
                'audit_time' => $version['audit_status'] === 0 ? null : $this->time($version['days_ago']),
                'status' => 1,
                'download_count' => 0,
                'is_current' => $version['is_current'],
            ]);
            $this->backdate($record, $version['days_ago']);

            $this->versionIds[$item['key']][$index] = $record->id;
        }
    }

    /**
     * 在 storage/app/public 下生成占位演示文件，返回其 sha256 哈希
     *
     * downloadFile() 用 public_path(ltrim($urlPath,'/')) 定位文件，public/storage 是指向
     * storage/app/public 的符号链接，故此处剥掉 /storage/ 前缀后按 storage 磁盘路径写入。
     * 文件已存在时直接复用，保证命令重复执行幂等；写入失败不中断填充，仅告警。
     *
     * @param  string  $urlPath    落库路径，如 /storage/niuren.boxcode/files/slug/1.0.0/slug-1.0.0.zip
     * @param  string  $slug       软件标识，写入占位内容便于人工辨认
     * @param  string  $versionNo  版本号
     * @param  string  $label      文件类型标签（安装包 / 源码包）
     * @return string 生成文件的 sha256 哈希，失败返回空串
     */
    private function createDemoFile(string $urlPath, string $slug, string $versionNo, string $label): string
    {
        $relPath = substr($urlPath, strlen(self::FILE_URL_PREFIX));
        $absPath = storage_path('app/public/' . $relPath);
        $dir     = dirname($absPath);

        if (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
            $this->warn("演示文件目录创建失败：{$dir}");

            return '';
        }

        if (! file_exists($absPath)) {
            $payload = "盒码演示数据占位文件\n"
                . "软件标识：{$slug}\n"
                . "版本：{$versionNo}\n"
                . "类型：{$label}\n"
                . "生成时间：" . now()->format('Y-m-d H:i:s') . "\n";

            if (@file_put_contents($absPath, $payload) === false) {
                $this->warn("演示文件写入失败：{$absPath}");

                return '';
            }
        }

        return (string) hash_file('sha256', $absPath);
    }

    /**
     * 为软件生成 3 张截图，序号在演示图片池内循环取用，避免引用不存在的图片
     */
    private function createScreenshots(int $softwareId, array $item): void
    {
        if ($item['shot_index'] === null) {
            return;
        }

        for ($offset = 0; $offset < 3; $offset++) {
            $index = ($item['shot_index'] - 1 + $offset) % self::SHOT_TOTAL + 1;
            $screenshot = SoftwareScreenshot::create([
                'software_id' => $softwareId,
                'image_url' => $this->image($index),
                'alt' => sprintf('%s 界面预览 %d', $item['name'], $offset + 1),
                'sort' => ($offset + 1) * 10,
            ]);
            $this->backdate($screenshot, $item['days_ago']);
        }
    }

    private function createTags(int $softwareId, array $item): void
    {
        foreach ($item['tags'] as $index => $tagName) {
            $tag = SoftwareTag::create([
                'software_id' => $softwareId,
                'tag_name' => $tagName,
                'tag_slug' => $item['slug'] . '-tag-' . ($index + 1),
            ]);
            $this->backdate($tag, $item['days_ago']);
        }
    }

    private function refreshSoftwareIds(): void
    {
        $this->softwareIds = [];
        $this->versionIds = [];
        foreach (array_merge(self::SOFTWARE_A, self::SOFTWARE_B) as $item) {
            $softwareId = Software::where('slug', $item['slug'])->value('id');
            if ($softwareId === null) {
                continue;
            }
            $this->softwareIds[$item['key']] = (int) $softwareId;
            $this->versionIds[$item['key']] = SoftwareVersion::where('software_id', $softwareId)
                ->orderBy('id')->pluck('id')->all();
        }
    }

    /**
     * 填充收藏、评分、评论、下载日志
     */
    private function seedInteractions(): void
    {
        if (Favorite::count() > 0 || Rating::count() > 0 || Comment::count() > 0 || DownloadLog::count() > 0) {
            $this->line('  互动数据：已有数据，跳过填充');

            return;
        }

        $this->seedFavorites();
        $this->seedRatings();
        $this->seedComments();
        $this->seedDownloadLogs();
    }

    private function seedFavorites(): void
    {
        foreach (self::FAVORITES as $index => $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $favorite = Favorite::create([
                'user_id' => $this->userId($item['user_index']),
                'software_id' => $softwareId,
            ]);
            $this->backdate($favorite, ($index * 2) % 30 + 1);
        }

        $this->line(sprintf('  收藏：新增 %d 条', Favorite::count()));
    }

    private function seedRatings(): void
    {
        foreach (self::RATINGS as $index => $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $rating = Rating::create([
                'user_id' => $this->userId($item['user_index']),
                'software_id' => $softwareId,
                'score' => $item['score'],
            ]);
            $this->backdate($rating, ($index * 3) % 30 + 1);
        }

        $this->line(sprintf('  评分：新增 %d 条', Rating::count()));
    }

    private function seedComments(): void
    {
        foreach (self::COMMENTS as $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $parentId = $this->resolveParentComment($item, $softwareId);
            $comment = Comment::create([
                'software_id' => $softwareId,
                'user_id' => $this->userId($item['user_index']),
                'parent_id' => $parentId,
                'reply_to_user_id' => $parentId === 0 ? 0 : $this->replyToUserId($parentId),
                'content' => $item['content'],
                'status' => $item['status'],
                'ip' => self::IPS[$item['user_index'] % count(self::IPS)],
            ]);
            $this->backdate($comment, $item['days_ago']);

            if ($parentId === 0) {
                $this->topCommentIds[$item['software']][] = $comment->id;
            }
        }

        $this->line(sprintf('  评论：新增 %d 条（含回复与隐藏评论）', Comment::count()));
    }

    /**
     * 解析评论的父级 ID：顶级评论返回 0
     */
    private function resolveParentComment(array $item, int $softwareId): int
    {
        if ($item['parent_index'] === null) {
            return 0;
        }

        $tops = $this->topCommentIds[$item['software']] ?? [];

        return $tops[$item['parent_index']] ?? 0;
    }

    private function replyToUserId(int $parentCommentId): int
    {
        return (int) Comment::where('id', $parentCommentId)->value('user_id');
    }

    private function seedDownloadLogs(): void
    {
        foreach (self::DOWNLOADS as $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $versionId = $this->versionIds[$item['software']][$item['version_index']] ?? 0;
            $userId = $item['user_index'] === null ? 0 : $this->userId($item['user_index']);
            $log = DownloadLog::create([
                'software_id' => $softwareId,
                'version_id' => $versionId,
                'user_id' => $userId,
                'download_type' => $item['type'],
                'ip' => self::IPS[abs(crc32($item['software'] . $item['days_ago'])) % count(self::IPS)],
                'user_agent' => self::USER_AGENTS[abs(crc32($item['software'])) % count(self::USER_AGENTS)],
            ]);
            $this->backdate($log, $item['days_ago']);
        }

        $this->line(sprintf('  下载日志：新增 %d 条（含未登录与源码下载）', DownloadLog::count()));
    }

    /**
     * 填充举报与申诉
     */
    private function seedReports(): void
    {
        if (Report::count() > 0) {
            $this->line('  举报：已有数据，跳过填充');

            return;
        }

        foreach (self::REPORTS as $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $report = Report::create([
                'user_id' => $this->userId($item['user_index']),
                'software_id' => $softwareId,
                'report_type' => $item['report_type'],
                'title' => $item['title'],
                'description' => $item['description'],
                'evidence' => $this->encodeJson($item['evidence']),
                'handle_status' => $item['handle_status'],
                'penalty_level' => $item['penalty_level'],
                'handle_remark' => $item['handle_remark'],
                'handle_user_id' => $this->adminId($item['handle_admin']),
                'handle_time' => $item['handle_days_ago'] === null ? null : $this->time($item['handle_days_ago']),
                'ip' => self::IPS[$item['user_index'] % count(self::IPS)],
            ]);
            $this->backdate($report, $item['days_ago']);
            $this->reportIds[$item['key']] = $report->id;
        }

        $this->seedAppeals();
        $this->line(sprintf('  举报：新增 %d 条，申诉：%d 条', Report::count(), ReportAppeal::count()));
    }

    private function seedAppeals(): void
    {
        foreach (self::APPEALS as $item) {
            $reportId = $this->reportIds[$item['report']] ?? 0;
            if ($reportId === 0) {
                continue;
            }
            $appeal = ReportAppeal::create([
                'report_id' => $reportId,
                'user_id' => $this->userId($item['user_index']),
                'title' => $item['title'],
                'description' => $item['description'],
                'evidence' => $this->encodeJson($item['evidence']),
                'review_status' => $item['review_status'],
                'review_remark' => $item['review_remark'],
                'review_user_id' => $this->adminId($item['review_admin']),
                'review_time' => $item['review_days_ago'] === null ? null : $this->time($item['review_days_ago']),
            ]);
            $this->backdate($appeal, $item['days_ago']);
        }
    }

    /**
     * 填充友情链接（按 url 幂等）
     */
    private function seedFriendLinks(): void
    {
        if (FriendLink::count() > 0) {
            $this->line('  友情链接：已有数据，跳过填充');

            return;
        }

        foreach (self::FRIEND_LINKS as $item) {
            FriendLink::create([
                'name' => $item['name'],
                'url' => $item['url'],
                'logo' => $this->image($item['logo_index']),
                'description' => $item['description'],
                'sort' => $item['sort'],
                'status' => $item['status'],
            ]);
        }

        $this->line(sprintf('  友情链接：新增 %d 条（含 1 条禁用）', FriendLink::count()));
    }

    /**
     * 填充通知与通知偏好
     */
    private function seedNotifications(): void
    {
        if (Notification::count() > 0) {
            $this->line('  通知：已有数据，跳过填充');

            return;
        }

        $this->seedNotificationRecords();
        $this->seedNotificationPrefs();
    }

    private function seedNotificationRecords(): void
    {
        foreach (self::NOTIFICATIONS as $item) {
            $notification = Notification::create([
                'user_id' => $item['user_index'] === null ? 0 : $this->userId($item['user_index']),
                'type' => $item['type'],
                'title' => $item['title'],
                'content' => $item['content'],
                'related_type' => $item['related_type'],
                'related_id' => $item['related'] === null ? 0 : $this->softwareId($item['related']),
                'is_read' => $item['is_read'],
                'read_time' => $item['is_read'] ? $this->time(max(0, $item['days_ago'] - 1)) : null,
            ]);
            $this->backdate($notification, $item['days_ago']);
        }

        $this->line(sprintf('  通知：新增 %d 条（含 %d 条全体公告）',
            Notification::count(), Notification::where('user_id', 0)->count()));
    }

    private function seedNotificationPrefs(): void
    {
        foreach (self::NOTIFICATION_PREFS as $item) {
            NotificationPreference::upsertByUser(
                $this->userId($item['user_index']),
                $item['prefs'],
                (bool) $item['email_notify']
            );
        }

        $this->line(sprintf('  通知偏好：新增 %d 条', NotificationPreference::count()));
    }

    /**
     * 填充安全扫描记录
     */
    private function seedSecurityScans(): void
    {
        if (SecurityScan::count() > 0) {
            $this->line('  安全扫描：已有数据，跳过填充');

            return;
        }

        foreach (self::SECURITY_SCANS as $item) {
            $softwareId = $this->softwareId($item['software']);
            if ($softwareId === 0) {
                continue;
            }
            $versionId = $this->versionIds[$item['software']][$item['version_index']] ?? 0;
            $filePath = (string) SoftwareVersion::where('id', $versionId)->value('file_path');
            $scan = SecurityScan::create([
                'software_id' => $softwareId,
                'version_id' => $versionId,
                'file_path' => $filePath,
                'file_hash' => $filePath === '' ? null : hash('sha256', $filePath),
                'scan_engine' => $item['engine'],
                'scan_result' => $item['result'],
                'positives' => $item['positives'],
                'total_engines' => $item['total_engines'],
                'permalink' => $item['engine'] === 'virustotal'
                    ? 'https://www.virustotal.com/gui/file/' . hash('sha256', $filePath)
                    : null,
                'message' => $item['message'],
            ]);
            $this->backdate($scan, $item['days_ago']);
        }

        $this->line(sprintf('  安全扫描：新增 %d 条（clean/low_risk/high_risk/unknown 全覆盖）', SecurityScan::count()));
    }

    /**
     * 回填冗余计数字段，保证与实际明细记录一致
     */
    private function syncCounters(): void
    {
        foreach ($this->softwareIds as $key => $softwareId) {
            $this->syncSoftwareCounters($softwareId);
            $this->syncVersionCounters($key);
        }

        foreach ($this->developerIds as $developerId) {
            DB::table('app_niuren_boxcode_developers')->where('id', $developerId)->update([
                'software_count' => Software::where('developer_id', $developerId)->count(),
                'total_downloads' => (int) Software::where('developer_id', $developerId)->sum('download_count'),
            ]);
        }

        $this->line(sprintf('  统计计数：已回填 %d 个软件、%d 个开发者',
            count($this->softwareIds), count($this->developerIds)));
    }

    private function syncSoftwareCounters(int $softwareId): void
    {
        $ratingAvg = (float) Rating::where('software_id', $softwareId)->avg('score');

        DB::table('app_niuren_boxcode_software')->where('id', $softwareId)->update([
            'download_count' => DownloadLog::where('software_id', $softwareId)->where('download_type', 1)->count(),
            'source_download_count' => DownloadLog::where('software_id', $softwareId)
                ->where('download_type', 2)->count(),
            'favorite_count' => Favorite::where('software_id', $softwareId)->count(),
            'comment_count' => Comment::where('software_id', $softwareId)->where('status', 1)->count(),
            'rating_avg' => round($ratingAvg, 1),
            'rating_count' => Rating::where('software_id', $softwareId)->count(),
        ]);
    }

    private function syncVersionCounters(string $softwareKey): void
    {
        foreach ($this->versionIds[$softwareKey] ?? [] as $versionId) {
            DB::table('app_niuren_boxcode_software_versions')->where('id', $versionId)->update([
                'download_count' => DownloadLog::where('version_id', $versionId)->count(),
            ]);
        }
    }

    /**
     * 清除应用缓存，避免填充后前台仍读取旧数据
     *
     * 分类树缓存 TTL 长达 1 小时，不清理会导致新数据长时间不可见。
     * 仅清理本应用私有缓存键，不使用 Cache::flush()。
     */
    private function clearAppCache(): void
    {
        CacheService::flushApp();

        $this->line('  应用缓存：已清除（首页推荐/最新/热门、分类树、sitemap）');
    }

    private function printSummary(): void
    {
        $rows = [
            ['分类', Category::count()],
            ['软件', Software::count()],
            ['软件版本', SoftwareVersion::count()],
            ['软件截图', SoftwareScreenshot::count()],
            ['软件标签', SoftwareTag::count()],
            ['开发者', Developer::count()],
            ['入驻申请', DeveloperApplication::count()],
            ['举报', Report::count()],
            ['申诉', ReportAppeal::count()],
            ['友情链接', FriendLink::count()],
            ['收藏', Favorite::count()],
            ['评分', Rating::count()],
            ['评论', Comment::count()],
            ['下载日志', DownloadLog::count()],
            ['通知', Notification::count()],
            ['通知偏好', NotificationPreference::count()],
            ['安全扫描', SecurityScan::count()],
        ];

        $this->newLine();
        $this->table(['业务表', '记录数'], $rows);
        $this->newLine();
        $this->line('提示：安装包与源码已生成小体积占位文件，前台下载可端到端跑通；');
        $this->line('      file_size 仍写软件模板声明的真实体积，仅用于前台展示效果。');
    }

    /**
     * 取启用用户 ID；下标越界时回绕，保证模板可长期复用
     */
    private function userId(int $index): int
    {
        return (int) $this->userIds[$index % count($this->userIds)];
    }

    /**
     * 取管理员 ID；index 为 null 表示尚无处理人
     */
    private function adminId(?int $index): int
    {
        if ($index === null) {
            return 0;
        }

        return (int) $this->adminIds[$index % count($this->adminIds)];
    }

    private function softwareId(string $key): int
    {
        return $this->softwareIds[$key] ?? 0;
    }

    /**
     * 生成演示图片路径；index 为 null 表示留空（前端降级为 Font Awesome 图标）
     */
    private function image(?int $index): string
    {
        if ($index === null) {
            return '';
        }

        return self::SHOT_DIR . str_pad((string) $index, 2, '0', STR_PAD_LEFT) . '.png';
    }

    private function encodeJson(?array $data): ?string
    {
        return $data === null ? null : json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * 回填记录创建时间并保存，使演示数据具备真实时间跨度
     *
     * 17 个模型均将 CREATED_AT 重定义为 create_time，给 created_at 赋值会写入不存在的列，
     * 故统一通过本方法回填。UPDATED_AT 为 null 的模型（截图/标签/收藏/下载日志）只写 create_time。
     */
    private function backdate(Model $model, int $daysAgo): void
    {
        $model->create_time = $this->time($daysAgo);
        $model->save();
    }

    private function time(int $daysAgo = 0): string
    {
        return now()->subDays($daysAgo)->format('Y-m-d H:i:s');
    }
}
