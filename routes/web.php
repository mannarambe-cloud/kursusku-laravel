<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AnalyticsController;


// ==================================================
// 1. HALAMAN PUBLIK
// ==================================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==================================================
// 2. LOGIN ADMIN DAN OPERATOR
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

});


// ==================================================
// 3. PENDAFTARAN VISITOR TANPA LOGIN
// ==================================================

Route::get('/daftar', [EnrollmentController::class, 'create'])
    ->name('enrollments.create');

Route::post('/daftar', [EnrollmentController::class, 'store'])
    ->name('enrollments.store');


// ==================================================
// 4. SEMUA PENGGUNA YANG SUDAH LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    // ----------------------------------------------
    // PROFIL PENGGUNA
    // ----------------------------------------------

    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');


    // ----------------------------------------------
    // LOGOUT
    // ----------------------------------------------

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ==================================================
    // 5. DASHBOARD ADMIN DAN OPERATOR
    // ==================================================

    Route::middleware('role:admin,operator')->group(function () {

        // ------------------------------------------
        // DASHBOARD
        // ------------------------------------------

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ------------------------------------------
        // AUDIT LOG
        // ------------------------------------------

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');


        // ------------------------------------------
        // ANALYTICS DASHBOARD
        // ------------------------------------------

        Route::get('/analytics', [AnalyticsController::class, 'index'])
            ->name('analytics.index');


        // ------------------------------------------
        // KELOLA COURSE
        // ADMIN DAN OPERATOR
        // ------------------------------------------

        Route::get('/courses', [CourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/create', [CourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [CourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{course}', [CourseController::class, 'show'])
            ->name('courses.show');

        Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{course}', [CourseController::class, 'update'])
            ->name('courses.update');


        // ------------------------------------------
        // KELOLA PARTICIPANTS
        // ADMIN DAN OPERATOR
        // ------------------------------------------

        Route::resource('participants', ParticipantController::class)
            ->except(['destroy']);


        // ------------------------------------------
        // KELOLA ENROLLMENTS
        // ADMIN DAN OPERATOR
        // ------------------------------------------

        Route::get('/enrollments', [EnrollmentController::class, 'index'])
            ->name('enrollments.index');

        Route::get('/enrollments/create', [EnrollmentController::class, 'createAdmin'])
            ->name('enrollments.admin.create');

        Route::post('/enrollments/admin', [EnrollmentController::class, 'storeAdmin'])
            ->name('enrollments.admin.store');

        Route::put('/enrollments/{enrollment}', [EnrollmentController::class, 'update'])
            ->name('enrollments.update');

    });


    // ==================================================
    // 6. KHUSUS ADMIN
    // ==================================================

    Route::middleware('role:admin')->group(function () {

        // ------------------------------------------
        // HAPUS COURSE
        // ------------------------------------------

        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
            ->name('courses.destroy');


        // ------------------------------------------
        // HAPUS PARTICIPANT
        // ------------------------------------------

        Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
            ->name('participants.destroy');


        // ------------------------------------------
        // HAPUS ENROLLMENT
        // ------------------------------------------

        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
            ->name('enrollments.destroy');

    });

});