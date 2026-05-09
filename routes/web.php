<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminRequestController;

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/

// 1. راوتات تسجيل الدخول (للزوار فقط)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

// 2. راوتات لوحة التحكم (محمية: تتطلب تسجيل دخول + أدمن)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // الصفحة الرئيسية للوحة التحكم
    Route::get('/dashboard', [AdminRequestController::class, 'index'])->name('admin.dashboard');

    // عمليات المعالجة (قبول / رفض)
    Route::post('/request/{id}/approve', [AdminRequestController::class, 'approve'])->name('admin.requests.approve');
    Route::post('/request/{id}/reject', [AdminRequestController::class, 'reject'])->name('admin.requests.reject');

    // تسجيل الخروج
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});