<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\VideoStreamController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.courses.index')
            : redirect()->route('student.courses.index');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('/demo-login/{role}', [AuthController::class, 'demoLogin'])->name('login.demo');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('courses', AdminCourseController::class);

        Route::post('courses/{course}/lessons', [AdminLessonController::class, 'store'])
            ->name('lessons.store');
        Route::put('courses/{course}/lessons/{lesson}', [AdminLessonController::class, 'update'])
            ->name('lessons.update');
        Route::delete('courses/{course}/lessons/{lesson}', [AdminLessonController::class, 'destroy'])
            ->name('lessons.destroy');
        Route::post('courses/{course}/lessons/reorder', [AdminLessonController::class, 'reorder'])
            ->name('lessons.reorder');
        Route::post('courses/{course}/lessons/{lesson}/video', [AdminLessonController::class, 'uploadVideo'])
            ->name('lessons.upload-video');
    });

Route::middleware(['auth', 'role:student,admin'])->group(function (): void {
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('student.courses.index');
    Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('student.courses.show');
    Route::post('/courses/{course}/lessons/{lesson}/progress', [StudentCourseController::class, 'toggleProgress'])
        ->name('student.lessons.progress');
});

Route::get('/lessons/{lesson}/video', [VideoStreamController::class, 'stream'])
    ->middleware('auth')
    ->name('lessons.video');
