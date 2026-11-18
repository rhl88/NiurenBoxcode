<?php

use App\Apps\NiurenBoxcode\Controllers\Admin\CategoryController;
use App\Apps\NiurenBoxcode\Controllers\Admin\DashboardController;
use App\Apps\NiurenBoxcode\Controllers\Admin\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\Admin\FriendLinkController;
use App\Apps\NiurenBoxcode\Controllers\Admin\ReportController;
use App\Apps\NiurenBoxcode\Controllers\Admin\SettingsController;
use App\Apps\NiurenBoxcode\Controllers\Admin\SoftwareController;
use Illuminate\Support\Facades\Route;

// ========== 页面路由（返回 HTML 视图） ==========
// 细粒度权限：niuren.boxcode.permission 校验 manifest 声明的应用权限码，超管自动放行。

// 仪表盘
Route::middleware('niuren.boxcode.permission:niuren.boxcode.manage')
    ->get('/', [DashboardController::class, 'index'])->name('dashboard');

// 软件管理
Route::middleware('niuren.boxcode.permission:niuren.boxcode.software.manage')->group(function () {
    Route::get('/software', [SoftwareController::class, 'index'])->name('software.index');
    Route::get('/software/create', [SoftwareController::class, 'create'])->name('software.create');
    Route::get('/software/{id}/edit', [SoftwareController::class, 'edit'])->name('software.edit');
    Route::get('/software/{id}/versions', [SoftwareController::class, 'versions'])->name('software.versions');
});

// 软件审核
Route::middleware('niuren.boxcode.permission:niuren.boxcode.software.audit')
    ->get('/software/{id}/audit', [SoftwareController::class, 'audit'])->name('software.audit');

// 分类管理
Route::middleware('niuren.boxcode.permission:niuren.boxcode.category.manage')->group(function () {
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
});

// 开发者管理
Route::middleware('niuren.boxcode.permission:niuren.boxcode.developer.manage')->group(function () {
    Route::get('/developer', [DeveloperController::class, 'index'])->name('developer.index');
    Route::get('/developer/{id}', [DeveloperController::class, 'show'])->name('developer.show');
    Route::get('/developer-applications', [DeveloperController::class, 'applications'])->name('developer.applications');
});

// 举报管理
Route::middleware('niuren.boxcode.permission:niuren.boxcode.report.manage')->group(function () {
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/{id}', [ReportController::class, 'show'])->name('report.show');
});

// 友链管理
Route::middleware('niuren.boxcode.permission:niuren.boxcode.friendlink.manage')->group(function () {
    Route::get('/friend-link', [FriendLinkController::class, 'index'])->name('friend-link.index');
    Route::get('/friend-link/create', [FriendLinkController::class, 'create'])->name('friend-link.create');
    Route::get('/friend-link/{id}/edit', [FriendLinkController::class, 'edit'])->name('friend-link.edit');
});

// 盒码设置（应用级配置管理，复用 niuren.boxcode.manage 权限）
Route::middleware('niuren.boxcode.permission:niuren.boxcode.manage')
    ->get('/settings', [SettingsController::class, 'index'])->name('settings.index');
