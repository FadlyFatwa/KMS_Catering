<?php

use App\Models\Knowledge;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeController;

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

Route::post(
    '/knowledge/{knowledge}/comment',
    [CommentController::class, 'store']
)->middleware('auth')->name('comment.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('category', CategoryController::class);
    Route::delete('/knowledge/{knowledge}', [KnowledgeController::class,'destroy'])
        ->name('knowledge.destroy');
});

Route::middleware(['auth','role:admin,karyawan'])->group(function () {
    Route::resource('knowledge', KnowledgeController::class)->except('destroy');
    // routes/web.php
    Route::post('/knowledge/{knowledge}/comment', [CommentController::class, 'store'])
        ->name('comment.store')
        ->middleware('auth');


    Route::get('/search/knowledge', DashboardController::class)
    ->middleware('auth');

});
require __DIR__.'/auth.php';
