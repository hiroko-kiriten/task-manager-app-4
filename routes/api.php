<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {  /**GET /api/userというURLが来たらこの処理を実行 */
    return $request->user(); /** 現在ログインしているユーザー*/
})->middleware('auth:sanctum'); /**ログインしている人だけアクセスできる */

// 公開API（認証不要）
Route::apiResource('tasks', TaskController::class)->only(['index', 'show']); /**APIリソースルートを登録（createとeditを除く)指定したアクションのみルートを登録 */
