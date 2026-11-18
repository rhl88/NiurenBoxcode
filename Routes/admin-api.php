<?php

use App\Apps\NiurenBoxcode\Controllers\Admin\CategoryController;
use App\Apps\NiurenBoxcode\Controllers\Admin\DashboardController;
use App\Apps\NiurenBoxcode\Controllers\Admin\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\Admin\FriendLinkController;
use App\Apps\NiurenBoxcode\Controllers\Admin\ReportController;
use App\Apps\NiurenBoxcode\Controllers\Admin\SettingsController;
use App\Apps\NiurenBoxcode\Controllers\Admin\SoftwareController;
use App\Apps\NiurenBoxcode\Controllers\Admin\UsersController;
use Illuminate\Support\Facades\Route;

// ========== 后台管理 API ==========
// 细粒度权限：niuren.boxcode.permission 校验 manifest 声明的应用权限码，超管自动放行。
// 说明：框架未绑定 Gate，内置 can: 会对所有人（含超管）返回 403，故统一改用应用中间件。

// ========== 仪表盘 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.manage'])->group(function () {
    Route::get('/dashboard/overview', [DashboardController::class, 'overview']);
});

// ========== 软件管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.software.manage'])->group(function () {
    // 注意：静态路由（无参数）必须在带{id}的动态路由之前
    Route::get('/software', [SoftwareController::class, 'list']);
    Route::post('/software', [SoftwareController::class, 'store']);

    // 上传
    Route::post('/software/upload-icon', [SoftwareController::class, 'uploadIcon']);
    Route::post('/software/upload-screenshot', [SoftwareController::class, 'uploadScreenshot']);
    Route::post('/software/upload-file', [SoftwareController::class, 'uploadFile']);

    // 批量操作
    Route::post('/software/batch-delete', [SoftwareController::class, 'batchDelete']);

    // 单条动态路由
    Route::get('/software/{id}', [SoftwareController::class, 'show']);
    Route::put('/software/{id}', [SoftwareController::class, 'update']);
    Route::delete('/software/{id}', [SoftwareController::class, 'destroy']);

    // 软件版本管理
    Route::get('/software/{id}/versions', [SoftwareController::class, 'versionList']);
    Route::post('/software/{id}/versions', [SoftwareController::class, 'versionStore']);
    Route::put('/software/{id}/versions/{versionId}', [SoftwareController::class, 'versionUpdate']);
    Route::delete('/software/{id}/versions/{versionId}', [SoftwareController::class, 'versionDestroy']);
    Route::post('/software/{id}/versions/{versionId}/set-current', [SoftwareController::class, 'versionSetCurrent']);
});

// ========== 软件审核 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.software.audit'])->group(function () {
    Route::post('/software/{id}/audit', [SoftwareController::class, 'doAudit']);
    Route::post('/software/{id}/toggle-status', [SoftwareController::class, 'toggleStatus']);
});

// ========== 分类管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.category.manage'])->group(function () {
    Route::get('/category', [CategoryController::class, 'list']);
    Route::post('/category', [CategoryController::class, 'store']);
    Route::get('/category/{id}', [CategoryController::class, 'show']);
    Route::put('/category/{id}', [CategoryController::class, 'update']);
    Route::delete('/category/{id}', [CategoryController::class, 'destroy']);
    Route::post('/category/reorder', [CategoryController::class, 'reorder']);
});

// ========== 开发者管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.developer.manage'])->group(function () {
    Route::get('/developer', [DeveloperController::class, 'list']);
    Route::get('/developer/{id}', [DeveloperController::class, 'detail']);
    Route::put('/developer/{id}/toggle-status', [DeveloperController::class, 'toggleStatus']);

    // 开发者入驻申请
    Route::get('/developer-applications', [DeveloperController::class, 'applicationList']);
    Route::get('/developer-applications/{id}', [DeveloperController::class, 'showApplication']);
    Route::post('/developer-applications/{id}/approve', [DeveloperController::class, 'approveApplication']);
    Route::post('/developer-applications/{id}/reject', [DeveloperController::class, 'rejectApplication']);
});

// ========== 举报管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.report.manage'])->group(function () {
    Route::get('/report', [ReportController::class, 'list']);
    Route::get('/report/{id}', [ReportController::class, 'detail']);
    Route::post('/report/{id}/handle', [ReportController::class, 'handle']);

    // 申诉处理
    Route::get('/appeal', [ReportController::class, 'appealList']);
    Route::post('/appeal/{id}/review', [ReportController::class, 'reviewAppeal']);
});

// ========== 友链管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.friendlink.manage'])->group(function () {
    Route::get('/friend-link', [FriendLinkController::class, 'list']);
    Route::post('/friend-link', [FriendLinkController::class, 'store']);
    Route::get('/friend-link/{id}', [FriendLinkController::class, 'show']);
    Route::put('/friend-link/{id}', [FriendLinkController::class, 'update']);
    Route::delete('/friend-link/{id}', [FriendLinkController::class, 'destroy']);
    Route::post('/friend-link/reorder', [FriendLinkController::class, 'reorder']);
});

// ========== 用户管理 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.manage'])->group(function () {
    Route::get('/user', [UsersController::class, 'list']);
    Route::get('/user/{id}', [UsersController::class, 'detail']);
    Route::put('/user/{id}/toggle-status', [UsersController::class, 'toggleStatus']);
});

// ========== 盒码设置 ==========
Route::middleware(['niuren.boxcode.permission:niuren.boxcode.manage'])->group(function () {
    Route::put('/settings', [SettingsController::class, 'save']);
});
