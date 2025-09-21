<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ArticleController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth.basic')->group(function () {
  // 管理員 CRUD 路由
  Route::apiResource('articles', ArticleController::class);
});
// 一般用戶可以瀏覽文章
Route::get('article/getList', [ArticleController::class, 'getList']);
