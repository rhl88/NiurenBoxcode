<?php

use App\Apps\NiurenBoxcode\Controllers\Home\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\Home\IndexController;
use App\Apps\NiurenBoxcode\Controllers\Home\SearchController;
use App\Apps\NiurenBoxcode\Controllers\Home\SoftwareController;
use Illuminate\Support\Facades\Route;

// ========== 首页 ==========
Route::get('/', [IndexController::class, 'index'])->name('index');

// ========== 软件详情页 ==========
Route::get('/software/{slug}', [SoftwareController::class, 'detail'])->name('software.detail');
Route::get('/software/{slug}/source', [SoftwareController::class, 'source'])->name('software.source');

// ========== 平台分类列表页（动态路由，约束仅匹配有效平台） ==========
Route::get('/{platform}', [IndexController::class, 'platform'])
    ->where('platform', 'pc|mobile|web|other')
    ->name('platform');
Route::get('/{platform}/{category}', [IndexController::class, 'category'])
    ->where('platform', 'pc|mobile|web|other')
    ->name('category');

// ========== 开发者主页 ==========
Route::get('/developer/{identifier}', [DeveloperController::class, 'index'])->name('developer.index');

// ========== 搜索页 ==========
Route::get('/search', [SearchController::class, 'index'])->name('search');

// ========== 标签聚合页 ==========
Route::get('/tag/{tag}', [IndexController::class, 'tag'])->name('tag');

// ========== 法律文件页面 ==========
// IndexController::legalPage(string $page) 必须收到 $page，路径中无参数时 Laravel 不会自动补默认值，
// 缺省会抛 ArgumentCountError（500）。故每条路由用 defaults() 显式绑定页面标识。
Route::get('/legal/terms', [IndexController::class, 'legalPage'])->defaults('page', 'terms')->name('legal.terms');
Route::get('/legal/privacy', [IndexController::class, 'legalPage'])->defaults('page', 'privacy')->name('legal.privacy');
Route::get('/legal/license', [IndexController::class, 'legalPage'])->defaults('page', 'license')->name('legal.license');
Route::get('/legal/disclaimer', [IndexController::class, 'legalPage'])->defaults('page', 'disclaimer')->name('legal.disclaimer');
Route::get('/legal/dmca', [IndexController::class, 'legalPage'])->defaults('page', 'dmca')->name('legal.dmca');

// ========== 文件下载（临时签名URL，versionId 约束为纯数字，防非法参数触发类型错误） ==========
// 路由名不可重复书写 niuren.boxcode 前缀：本文件在 name('niuren.boxcode.home.') 分组内加载，
// Laravel 会自动拼接分组名，写全名会得到 niuren.boxcode.home.niuren.boxcode.download.file，
// 导致 SoftwareController 的 temporarySignedRoute() 找不到路由而下载失败。
Route::get('/download/file/{versionId}', [SoftwareController::class, 'downloadFile'])
    ->whereNumber('versionId')
    ->name('download.file');

// ========== SEO 路由 ==========
Route::get('/robots.txt', [IndexController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [IndexController::class, 'sitemap'])->name('sitemap');