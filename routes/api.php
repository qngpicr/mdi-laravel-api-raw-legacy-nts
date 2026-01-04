<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CpuController;

// 기본 홈 라우트
Route::get('/', function () {
    return response()->json(['message' => 'Welcome to MDI Laravel API']);
});

// CPU 관련 API 라우트
Route::get('cpus', [CpuController::class, 'index']);                   // 전체 CPU 목록
Route::get('cpus/{id}', [CpuController::class, 'show']);               // 특정 CPU 조회
Route::get('cpus/name/{name}', [CpuController::class, 'byName']);      // 이름으로 조회
Route::get('cpus/search/{name}', [CpuController::class, 'searchByName']); // 이름 LIKE 검색
Route::get('cpus/hot', [CpuController::class, 'hot']);                 // 인기 CPU 목록
Route::get('cpus/manufacturer/{manf}', [CpuController::class, 'byManufacturer']); // 제조사별 조회
Route::get('cpus/core/{core}', [CpuController::class, 'byCore']);      // 코어 수별 조회
Route::get('cpus/thread/{thread}', [CpuController::class, 'byThread']); // 쓰레드 수별 조회
Route::get('cpus/release/{year}', [CpuController::class, 'byRelease']); // 출시년도별 조회
Route::get('cpus/distribution', [CpuController::class, 'distribution']); // 코어 분포 집계

// CPU 관련 API 라우트(그룹)
// Route::prefix('cpus')->group(function () {
//     Route::get('/', [CpuController::class, 'index']);
//     Route::get('hot', [CpuController::class, 'hot']);
//     Route::get('distribution', [CpuController::class, 'distribution']);
//     Route::get('{id}', [CpuController::class, 'show']);
//     Route::get('name/{name}', [CpuController::class, 'byName']);
//     Route::get('search/{name}', [CpuController::class, 'searchByName']);
//     Route::get('manufacturer/{manf}', [CpuController::class, 'byManufacturer']);
//     Route::get('core/{core}', [CpuController::class, 'byCore']);
//     Route::get('thread/{thread}', [CpuController::class, 'byThread']);
//     Route::get('release/{year}', [CpuController::class, 'byRelease']);
// });
