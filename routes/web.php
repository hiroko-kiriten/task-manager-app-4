<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () { /**認証済みユーザーのみアクセス可能,グループ内のルートに共通のミドルウェアを適用 */
    Route::get('/tasks', fn() => 'タスク一覧（準備中）')->name('tasks.index');
   // タスクの仮ルート（次のセクションで本実装に置き換え）
    Route::resource('categories', CategoryController::class);
    
});