<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\SubadminController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\doctor\DoctorController;
use App\Http\Controllers\patient\PatientController;

Route::get('/', function () {
  return view('welcome');
});

Route::get('/dashboard', function () {
  return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//require __DIR__.'/auth.php';


Route::group(["prefix" => "admin", "namespace" => "admin", 'as' => 'admin.'], function () {
  // Route::get('/', function () {
  //     return view('welcome1');
  // });
  Route::get('/', [AdminController::class, 'index'])->name('login');
  Route::post('/verifylogin', [AdminController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'admin'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AdminController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [AdminController::class, 'changePassword'])->name('changePassword');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');
    //category
    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/add-category', [CategoryController::class, 'create'])->name('add-category');
    Route::post('/add-category', [CategoryController::class, 'store'])->name('add-category.post');
    Route::get('/edit-category/{category_id}', [CategoryController::class, 'edit'])->name('edit-category');
    Route::put('/update-category/{category_id}', [CategoryController::class, 'update'])->name('update.put');
    Route::get('/delete-category/{category_id}', [CategoryController::class, 'delete'])->name('delete');
    Route::get('/reset-category-status/{encryptCode}', [CategoryController::class, 'resetCategoryStatus'])->name('reset-category-status');

    //product
    Route::get('/product', [ProductController::class, 'index'])->name('product');
    Route::get('/add-product', [ProductController::class, 'create'])->name('add-product');
    Route::post('/add-product', [ProductController::class, 'store'])->name('add-product.post');
    Route::get('/edit-product/{product_id}', [ProductController::class, 'edit'])->name('edit-product');
    Route::put('/update-product/{product_id}', [ProductController::class, 'update'])->name('update.put.product');
    Route::get('/delete-product/{product_id}', [ProductController::class, 'delete'])->name('delete');
    Route::get('/reset-product-status/{encryptCode}', [ProductController::class, 'resetProductStatus'])->name('reset-product-status');

    //User
    Route::get('/user', [SubadminController::class, 'index'])->name('user');
    Route::get('/user-list-table', [SubadminController::class, 'userListTable'])->name('user.list.table');
    Route::get('/add-user', [SubadminController::class, 'create'])->name('add-user');
    Route::post('/add-user', [SubadminController::class, 'store'])->name('add-user.post');
    Route::get('/edit-user/{subadmin_id}', [SubadminController::class, 'edit'])->name('edit-user');
    Route::put('/update-user/{subadmin_id}', [SubadminController::class, 'update'])->name('update.user');
    Route::get('/delete-user/{subadmin_id}', [SubadminController::class, 'destroy'])->name('user.delete');
    Route::get('/reset-user-status/{encryptCode}', [SubadminController::class, 'resetuserStatus'])->name('reset-user-status');
  });
});

Route::group(["prefix" => "doctor", "namespace" => "doctor", 'as' => 'doctor.'], function () {
  Route::get('/', [DoctorController::class, 'index'])->name('login');
  Route::post('/verifylogin', [DoctorController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'doctor'], function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [DoctorController::class, 'logout'])->name('logout');
    Route::get('/change-password', [DoctorController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [DoctorController::class, 'changePassword'])->name('changePassword');
    //   Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    //   Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    //   Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');

  });
});

Route::group(["prefix" => "patient", "namespace" => "patient", 'as' => 'patient.'], function () {
  Route::get('/', [PatientController::class, 'index'])->name('login');
  Route::post('/verifylogin', [PatientController::class, 'verifyLogin'])->name('verifylogin');
  Route::group(['middleware' => 'patient'], function () {
    Route::get('/dashboard', [PatientController::class, 'dashboardView'])->name('dashboard');
    Route::get('/logout', [PatientController::class, 'logout'])->name('logout');
    Route::get('/change-password', [PatientController::class, 'showChangePasswordForm'])->name('changePassword');
    Route::post('/change-password', [PatientController::class, 'changePassword'])->name('changePassword');
    //   Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    //   Route::post('/post-settings', [SettingsController::class, 'postSettings'])->name('post-settings');
    //   Route::post('/settings-social', [SettingsController::class, 'postSettingsSocial'])->name('post-settings-social');

  });
});
