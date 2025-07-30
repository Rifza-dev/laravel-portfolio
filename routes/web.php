<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\homePageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [homePageController::class, 'index']);
// routes/web.php or routes/api.php
Route::get('/project-details/{id}', [ProjectController::class, 'details']);
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/project', [ProjectController::class, 'index']);
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/contact', function () {
    return view('contact');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('blogs', \App\Http\Controllers\Admin\BlogController::class);
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('technology', \App\Http\Controllers\Admin\TechnologyController::class);
});
