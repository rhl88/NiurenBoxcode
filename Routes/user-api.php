<?php

use App\Apps\NiurenBoxcode\Controllers\User\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\User\NotificationController;
use App\Apps\NiurenBoxcode\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

// 用户端 API 路由（需登录）
Route::middleware(['auth:web', 'front_user_status'])->group(function () {
    // 收藏
    Route::get('/favorites', [UserController::class, 'favoriteList']);

    // 评论
    Route::get('/comments', [UserController::class, 'commentList']);
    Route::delete('/comments/{commentId}', [UserController::class, 'commentDestroy']);

    // 通知中心
    Route::get('/notifications', [NotificationController::class, 'list']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    // 通知偏好设置
    Route::get('/notification-prefs', [NotificationController::class, 'getPrefs']);
    Route::put('/notification-prefs', [NotificationController::class, 'updatePrefs']);

    // 开发者入驻
    Route::get('/developer/status', [UserController::class, 'developerStatus']);
    Route::post('/developer/apply', [UserController::class, 'developerApplySubmit']);

    // ========== 开发者端 API 路由 ==========
    Route::prefix('developer')->group(function () {
        // 数据统计
        Route::get('/stats', [DeveloperController::class, 'stats']);
        // 软件管理
        Route::get('/software', [DeveloperController::class, 'softwareList']);
        Route::post('/software', [DeveloperController::class, 'softwareStore']);
        Route::get('/software/{id}', [DeveloperController::class, 'softwareShow']);
        Route::put('/software/{id}', [DeveloperController::class, 'softwareUpdate']);
        Route::delete('/software/{id}', [DeveloperController::class, 'softwareDestroy']);
        Route::post('/software/{id}/toggle', [DeveloperController::class, 'toggleStatus']);
        // 版本管理
        Route::get('/software/{softwareId}/versions', [DeveloperController::class, 'versionList']);
        Route::post('/software/{softwareId}/versions', [DeveloperController::class, 'versionStore']);
        Route::put('/software/{softwareId}/versions/{versionId}', [DeveloperController::class, 'versionUpdate']);
        Route::delete('/software/{softwareId}/versions/{versionId}', [DeveloperController::class, 'versionDestroy']);
        // 文件上传
        Route::post('/upload-icon', [DeveloperController::class, 'uploadIcon']);
        Route::post('/upload-screenshot', [DeveloperController::class, 'uploadScreenshot']);
        Route::post('/upload-file', [DeveloperController::class, 'uploadFile']);
    });
});