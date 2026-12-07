<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DriverNipController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicantTrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LowonganController;
use Illuminate\Support\Facades\Route;

// =====================================================
// HALAMAN PUBLIK
// =====================================================

Route::get('/', [LowonganController::class, 'index'])->name('home');

Route::get('/pendaftaran', [ApplicantController::class, 'create'])
    ->name('pendaftaran');

Route::post('/pendaftaran', [ApplicantController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pendaftaran.store');

Route::get('/cek-status', [ApplicantTrackingController::class, 'index'])
    ->name('cek-status');

Route::post('/cek-status', [ApplicantTrackingController::class, 'check'])
    ->middleware('throttle:10,1')
    ->name('cek-status.check');

Route::post('/cek-status/lupa-id', [ApplicantTrackingController::class, 'forgotId'])
    ->middleware('throttle:10,1')
    ->name('cek-status.forgot-id');

Route::post('/faq', [LowonganController::class, 'storeFaq'])
    ->middleware(['auth', 'throttle:10,1'])
    ->name('faq.store');

Route::post('/testimoni', [LowonganController::class, 'storeTestimonial'])
    ->middleware(['auth', 'pengemudi', 'throttle:10,1'])
    ->name('testimoni.store');

// =====================================================
// AUTENTIKASI (dipakai bersama: admin & user biasa)
// =====================================================

Route::middleware(['guest', 'prevent.back'])->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');
    
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/lupa-password', [AuthController::class, 'verifyForgotPassword'])
        ->middleware('throttle:5,1')
        ->name('password.verify');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =====================================================
// DASHBOARD UNTUK USER / PENGEMUDI (bukan admin)
// =====================================================

Route::middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/dashboard/foto-profil', [DashboardController::class, 'updatePhoto'])
        ->name('dashboard.photo');

    Route::delete('/dashboard/foto-profil', [DashboardController::class, 'deletePhoto'])
        ->name('dashboard.photo.delete');

    Route::post('/dashboard/aktivasi-pengemudi', [DashboardController::class, 'activateDriver'])
        ->name('dashboard.activate-driver');
});

// =====================================================
// HALAMAN KHUSUS ADMIN (wajib login DAN role admin)
// =====================================================

Route::middleware(['auth', 'admin', 'prevent.back'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Data pelamar
    Route::get('/pelamar', [ApplicantController::class, 'index'])
        ->name('applicants.index');
    Route::get('/pelamar/{applicant}', [ApplicantController::class, 'show'])
        ->name('applicants.show');
    Route::put('/pelamar/{applicant}', [ApplicantController::class, 'update'])
        ->name('applicants.update');
    Route::delete('/pelamar/{applicant}', [ApplicantController::class, 'destroy'])
        ->name('applicants.destroy');

    // FAQ (admin hanya menjawab dan menghapus)
    Route::get('/faq', [FaqController::class, 'index'])->name('faqs.index');
    Route::put('/faq/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    // Testimoni (admin hanya menghapus)
    Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::delete('/testimoni/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    // NIP Pengemudi (untuk pengemudi lama & pelamar diterima)
    Route::get('/pengemudi', [DriverNipController::class, 'index'])->name('drivers.index');
    Route::post('/pengemudi', [DriverNipController::class, 'store'])->name('drivers.store');
    Route::delete('/pengemudi/{driver}', [DriverNipController::class, 'destroy'])->name('drivers.destroy');
});
