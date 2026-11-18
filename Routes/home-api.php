<?php

use App\Apps\NiurenBoxcode\Controllers\Home\DeveloperController;
use App\Apps\NiurenBoxcode\Controllers\Home\IndexController;
use App\Apps\NiurenBoxcode\Controllers\Home\SearchController;
use App\Apps\NiurenBoxcode\Controllers\Home\SoftwareController;
use Illuminate\Support\Facades\Route;

// ========== 首页数据 ==========
Route::get('/index/featured', [IndexController::class, 'featured']);
Route::get('/index/latest', [IndexController::class, 'latest']);
Route::get('/index/popular', [IndexController::class, 'popular']);

// ========== 软件相关 ==========
// 软件列表（支持分页、筛选、排序）
Route::get('/software', [SoftwareController::class, 'list']);
// 软件详情
Route::get('/software/{slug}', [SoftwareController::class, 'detail']);
// 软件版本历史
Route::get('/software/{slug}/versions', [SoftwareController::class, 'versions']);
// 源码信息
Route::get('/software/{slug}/source', [SoftwareController::class, 'sourceInfo']);

// ========== 下载 ==========
// 获取下载链接（临时签名URL）
Route::get('/download/{slug}/get-url', [SoftwareController::class, 'getDownloadUrl']);
// 下载回调（记录下载量）
Route::post('/download/{slug}/callback', [SoftwareController::class, 'downloadCallback']);

// ========== 分类数据 ==========
Route::get('/category/tree', [IndexController::class, 'categoryTree']);

// ========== 开发者数据 ==========
Route::get('/developer/{identifier}', [DeveloperController::class, 'detail']);
Route::get('/developer/{identifier}/software', [DeveloperController::class, 'softwareList']);

// ========== 搜索 ==========
Route::get('/search', [SearchController::class, 'doSearch']);
Route::get('/search/suggest', [SearchController::class, 'suggest']);

// ========== 需要登录的接口 ==========
Route::middleware('auth')->group(function () {
    // 收藏
    Route::post('/favorite/{softwareId}/toggle', [SoftwareController::class, 'toggleFavorite']);
    Route::get('/favorite/list', [SoftwareController::class, 'favoriteList']);

    // 评分
    Route::post('/rating/{softwareId}', [SoftwareController::class, 'rate']);

    // 评论
    Route::get('/comment/{softwareId}', [SoftwareController::class, 'commentList']);
    Route::post('/comment/{softwareId}', [SoftwareController::class, 'commentStore']);
    Route::delete('/comment/{commentId}', [SoftwareController::class, 'commentDestroy']);

    // 举报
    Route::post('/report', [SoftwareController::class, 'report']);

    // 软件收录申请
    Route::post('/submit-request', [SoftwareController::class, 'submitRequest']);
});