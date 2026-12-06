<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SliderController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::post('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');
Route::get('/verify', [AdminController::class, 'ShowVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'VerificationVerify'])->name('custom.verification.verify');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->middleware(['verified'])->name('dashboard');
    Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');

    // Slider datatable actions
    Route::post('sliders/status', [SliderController::class, 'status'])->name('slider.status');
    Route::post('sliders/delete', [SliderController::class, 'delete'])->name('slider.delete');

    Route::resource('sliders', SliderController::class);

    // Service datatable actions
    Route::post('services/status', [ServiceController::class, 'status'])->name('service.status');
    Route::post('services/delete', [ServiceController::class, 'delete'])->name('service.delete');

    Route::resource('services', ServiceController::class);

});
