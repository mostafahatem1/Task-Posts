<?php

use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\Dashboard\NotificationController;
use App\Http\Controllers\Frontend\Dashboard\ProfileController;
use App\Http\Controllers\Frontend\Dashboard\SettingController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewSebscriberController;
use App\Http\Controllers\Frontend\PostController;
use Illuminate\Support\Facades\Auth;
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

Route::group(['as' => 'frontend.'], function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');



    Route::get('/category/{slug}', CategoryController::class)->name('category.posts');

    // Route  Post //////////////////////////////////////////////////////////////////////////////
    Route::controller(PostController::class)->prefix('post')->name('post.')->group(function () {
        Route::get('/search',  'search')->name('search');
        Route::get('/{slug}', 'show')->name('show');
    });
    /////////////////////////////////////////////////////////////////////////////////////////////



    // Route Dashboard user //////////////////////////////////////////////////////////////////////////////
    Route::prefix('account')->name('dashboard.')->middleware('auth','verified')->group(function () {
      Route::controller(ProfileController::class)->group(function () {
          Route::get('/profile', 'index')->name('profile');
          Route::post('/post/store', 'storePost')->name('post.store');
          Route::delete('/post/delete/{id}', 'deletePost')->name('post.delete');
          Route::get('/post/edit/{id}', 'editPost')->name('post.edit');
          Route::post('/post/update', 'updatePost')->name('post.update');
          Route::post('/post/image/delete', 'deletePostImage')->name('post.remove_image');
        });
        Route::controller(SettingController::class)->group(function () {
            Route::get('/setting', 'index')->name('setting');
            Route::post('/update/setting', 'updateSetting')->name('setting.update');
            // Route::post('/update/password', 'updatePassword')->name('password.update');
        });

    });

    ///////////////////////////////////////////////////////////////////////////////////////////////////////

    // login and register
    Route::get('frontend/login', function () {
        return view('frontend.auth.login');
    })->name('login')->middleware('guest');
    Route::get('frontend/register', function () {
        return view('frontend.auth.register');
    })->name('register')->middleware('guest');

    Route::get('frontend/forgot-password', function () {
        return view('frontend.auth.passwords.email');
    })->name('forgot.password')->middleware('guest');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
