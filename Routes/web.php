<?php

use App\Apps\CmsproCleaner\Controllers\CleanerController;
use Illuminate\Support\Facades\Route;

// 页面路由
Route::get('/', [CleanerController::class, 'index']);

// API 路由
Route::prefix('api')->group(function () {
    // 扫描全部应用的 runtime_files，返回目录清单及可清理项
    Route::post('/scan', [CleanerController::class, 'apiScan']);
    // 计算指定目录的可清理文件（预览）
    Route::post('/preview', [CleanerController::class, 'apiPreview']);
    // 执行删除
    Route::post('/clean', [CleanerController::class, 'apiClean']);
});