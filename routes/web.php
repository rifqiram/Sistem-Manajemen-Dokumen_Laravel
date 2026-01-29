<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArchiveController;

// =============================
// WELCOME / LANDING PAGE
// =============================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// =============================
// AUTHENTICATION (GUEST ONLY)
// =============================
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =============================
// ROUTES AFTER LOGIN
// =============================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // =============================
    // DOCUMENTS (ADMIN & STAFF)
    // =============================
    Route::prefix('documents')->group(function () {

        // List dokumen aktif
        Route::get('/', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/filter/{status}', [DocumentController::class, 'index'])->name('documents.filter');

        // Arsip (read only)
        Route::get('/arsip', [DocumentController::class, 'archived'])->name('documents.arsip');

        // Preview dokumen PDF & log via AJAX
        Route::get('/view-pdf/{document}', [DocumentController::class, 'viewPdf'])->name('documents.view_pdf');
        Route::post('/log-view', [DocumentController::class, 'logViewAjax'])->name('documents.log_view');

        // Preview dokumen lain
        Route::get('/preview/{document}', [DocumentController::class, 'preview'])->name('documents.preview');

        // Download dokumen
        Route::get('/download/{document}', [DocumentController::class, 'download'])
            ->middleware('role:staff,admin')
            ->name('documents.download');

        // History
        Route::get('/history', [DocumentController::class, 'history'])->name('documents.history');
        Route::delete('/history/delete', [DocumentController::class, 'deleteSelectedHistory'])
            ->middleware('role:admin')
            ->name('documents.history.delete');

        // -----------------------------
        // STAFF ROUTES
        // -----------------------------
        Route::middleware('role:staff')->group(function () {
            Route::get('/upload', [DocumentController::class, 'staffCreate'])->name('documents.staff.create');
            Route::post('/upload', [DocumentController::class, 'staffStore'])->name('documents.staff.store');
        });

        // -----------------------------
        // ADMIN ROUTES
        // -----------------------------
        Route::middleware('role:admin')->group(function () {
            Route::get('/create', [DocumentController::class, 'create'])->name('documents.create');
            Route::post('/', [DocumentController::class, 'store'])->name('documents.store');
            Route::get('/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
            Route::put('/{document}', [DocumentController::class, 'update'])->name('documents.update');
            Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
        });
    });

    // =============================
    // ARCHIVES / ARSIP (ADMIN ONLY)
    // =============================
    Route::middleware('role:admin')->prefix('arsip')->group(function () {
        Route::get('/', [ArchiveController::class, 'index'])->name('archives.index');
        Route::post('/{archive}/restore', [ArchiveController::class, 'restore'])->name('archives.restore');
        Route::delete('/{archive}', [ArchiveController::class, 'destroy'])->name('archives.destroy');
    });

    // =============================
    // USER MANAGEMENT (ADMIN ONLY)
    // =============================
    Route::middleware('role:admin')->prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('users.index');
        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/', [UserController::class, 'store'])->name('users.store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
