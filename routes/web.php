<?php

use App\Http\Controllers\User\UserDocumentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\AdminDocumentController;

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
    //return view('welcome');
    return redirect()->route('login');
});

Route::controller(AuthenticatedSessionController::class)->group(function () {
    Route::get('/login', 'create')->name('login');
    Route::post('/login', 'store');
    Route::get('/logout', 'destroy')->name('logout');
});

Route::controller(RegisteredUserController::class)->group(function () {
    Route::get('/register', 'create')->name('register');
    Route::post('/register', 'store');
});

Route::controller(NewPasswordController::class)->group(function () {
    Route::get('/reset-password', 'create')->name('password.reset');
    Route::post('/reset-password', 'store')->name('password.update');
});

Route::middleware(['auth', 'verified'])->get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::group(['middleware' => 'admin'], function () {

    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin-dashboard', "adminHome")->name('adminHome');
        Route::get('/admin/document/view/{documentId}', 'view')->name('admin.document.view');
    });
    Route::controller(AdminDocumentController::class)->group(function () {
        Route::get('/admin/document/create', 'create')->name('admin.document.create');
        Route::post('/admin/document/store', 'store')->name('admin.document.store');
        Route::get('/admin/document/edit/{documentId}', 'edit')->name('admin.document.edit');
        Route::post('/admin/document/update', 'update')->name('admin.document.update');
        Route::get('/admin/document/delete/{documentId}', 'destroy')->name('admin.document.destroy');
    });


});

Route::group(['middleware' => 'user'], function () {

    Route::controller(UserController::class)->group(function () {
        Route::get('/user-dashboard', "userHome")->name('userHome');
        Route::get('/view-document/{documentId}', 'view')->name('document.view');
    });

    Route::controller(UserDocumentController::class)->group(function () {
        Route::get('/create-document', 'create')->name('document.create');
        Route::post('/store-document', 'store')->name('document.store');
        Route::get('/edit-document/{documentId}', 'edit')->name('document.edit');
        Route::post('/update-document', 'update')->name('document.update');
        Route::get('/delete-document/{documentId}', 'destroy')->name('document.destroy');
    });
});

