<?php

use App\Apps\NiurenBoxcode\Controllers\User\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\User\NotificationController;
use App\Apps\NiurenBoxcode\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// 用户端页面路由（需登录）
// 认证（未登录跳 /user/login）与禁用账号校验由 ServiceProvider 路由组中间件统一接管；
// 路由名不再携带 user. 前缀，避免与分组前缀 niuren.boxcode.user. 拼接成双 user。
// 我的收藏
Route::get('/favorites', [UserController::class, 'favorites'])->name('favorites');
// 我的评论
Route::get('/comments', [UserController::class, 'comments'])->name('comments');
// 通知中心
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
// 开发者入驻
Route::get('/developer/apply', [UserController::class, 'developerApply'])->name('developer.apply');

// ========== 开发者端页面路由 ==========
Route::prefix('developer')->name('developer.')->group(function () {
    // 数据面板
    Route::get('/dashboard', [DeveloperController::class, 'dashboard'])->name('dashboard');
    // 软件管理
    Route::get('/software', [DeveloperController::class, 'softwareIndex'])->name('software');
    Route::get('/software/create', [DeveloperController::class, 'softwareCreate'])->name('software.create');
    Route::get('/software/{id}/edit', [DeveloperController::class, 'softwareEdit'])->name('software.edit');
    // 版本管理
    Route::get('/software/{softwareId}/versions', [DeveloperController::class, 'versionIndex'])->name('versions');
});