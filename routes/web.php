<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\EducationController;
use App\Http\Controllers\Web\AiTradeController;
use App\Http\Controllers\Web\ReferralController;
use App\Http\Controllers\Web\ProgressController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/education', [EducationController::class, 'index'])->name('education.index');
Route::get('/education/{slug}', [EducationController::class, 'show'])->name('education.course');
Route::get('/ai-trade', [AiTradeController::class, 'index'])->name('ai.trade');
Route::get('/referral', [ReferralController::class, 'index'])->name('referral');
Route::get('/progress', [ProgressController::class, 'index'])->name('progress');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');

    Route::middleware('auth')->group(function () {
        Route::get('/', fn () => view('admin.dashboard'))->name('admin.dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        Route::resource('courses', CourseController::class)->names('admin.courses');
        Route::get('courses/{course}/lessons', [LessonController::class, 'index'])->name('admin.lessons.index');
        Route::get('courses/{course}/lessons/create', [LessonController::class, 'create'])->name('admin.lessons.create');
        Route::post('courses/{course}/lessons', [LessonController::class, 'store'])->name('admin.lessons.store');
        Route::get('courses/{course}/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('admin.lessons.edit');
        Route::put('courses/{course}/lessons/{lesson}', [LessonController::class, 'update'])->name('admin.lessons.update');
        Route::delete('courses/{course}/lessons/{lesson}', [LessonController::class, 'destroy'])->name('admin.lessons.destroy');
    });
});
