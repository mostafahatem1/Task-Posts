<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GeneralController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;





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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

//// Authentication Routes   Login & Registration & Logout

Route::post('/user/login', [LoginController::class, 'login']);
Route::delete('/user/logout', [LoginController::class, 'logout'])->middleware('auth:api');
Route::post('/user/register', [RegisterController::class, 'register']);
//////////////////////////////////////////////////////////////////////////////////////////

///////////////////    Fetch Posts            //////////////////

Route::get('/all/posts',[GeneralController::class, 'allPosts']);
Route::post('/search/posts', [GeneralController::class, 'searchPosts']);
Route::get('/show/{slug}/post/', [GeneralController::class, 'showPosts']);

Route::get('/all/categories', [CategoryController::class, 'allCategories']);
Route::get('/category/{slug}/posts', [CategoryController::class, 'categoryPosts']);
///////////////////////////////////////////////////////////////////////////////////////
