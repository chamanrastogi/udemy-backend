<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\AboutPageController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\ContactPageController;
use App\Http\Controllers\Backend\GatewayOneController;
use App\Http\Controllers\Backend\GatewayTwoController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SiteSettingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\TestimonialController;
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

    // Site settings (update only)
    Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

    // About page (update only)
    Route::get('about', [AboutPageController::class, 'edit'])->name('about.edit');
    Route::put('about', [AboutPageController::class, 'update'])->name('about.update');

    // Contact page (update only)
    Route::get('contact', [ContactPageController::class, 'edit'])->name('contact.edit');
    Route::put('contact', [ContactPageController::class, 'update'])->name('contact.update');

    // Blog category datatable actions
    Route::post('blog-categories/delete', [BlogCategoryController::class, 'delete'])->name('blog-categories.delete');
    Route::resource('blog-categories', BlogCategoryController::class);

    // Blog post datatable actions
    Route::post('blog-posts/delete', [BlogPostController::class, 'delete'])->name('blog-posts.delete');
    Route::resource('blog-posts', BlogPostController::class);

    // Testimonial datatable actions
    Route::post('testimonials/delete', [TestimonialController::class, 'delete'])->name('testimonials.delete');
    Route::resource('testimonials', TestimonialController::class);

    // Gateway one datatable actions
    Route::post('gateway-ones/delete', [GatewayOneController::class, 'delete'])->name('gateway-ones.delete');
    Route::resource('gateway-ones', GatewayOneController::class);

    // Gateway two datatable actions
    Route::post('gateway-twos/delete', [GatewayTwoController::class, 'delete'])->name('gateway-twos.delete');
    Route::resource('gateway-twos', GatewayTwoController::class);

});
