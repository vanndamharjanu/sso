<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'portal.index' : 'login'));
Route::view('/syarat-layanan', 'legal.terms')->name('legal.terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('legal.privacy');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:30,1')->name('login.attempt');

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('auth.google.callback');

    Route::get('/lupa-password', [ForgotPasswordController::class, 'showFormEmail'])->name('password.request');
    Route::post('/lupa-password', [ForgotPasswordController::class, 'sendOtp'])->middleware('throttle:10,1')->name('password.email');
    Route::get('/lupa-password/verifikasi', [ForgotPasswordController::class, 'showFormOtp'])->name('password.otp.form');
    Route::post('/lupa-password/verifikasi', [ForgotPasswordController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('password.otp.verify');
    Route::get('/lupa-password/reset', [ForgotPasswordController::class, 'showFormReset'])->name('password.reset.form');
    Route::post('/lupa-password/reset', [ForgotPasswordController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update.mandiri');
});

Route::get('/sso/logout', [LoginController::class, 'ssoLogout'])
    ->middleware('throttle:30,1')
    ->name('sso.logout');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
    Route::get('/akun', [PortalController::class, 'account'])->name('portal.account');
    Route::get('/akun/password', [PortalController::class, 'showPasswordForm'])->name('portal.password');
    Route::post('/akun/password', [PortalController::class, 'updatePassword'])
        ->middleware('throttle:10,1')
        ->name('portal.password.update');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
        Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::post('/clients/{client}/toggle', [ClientController::class, 'toggleStatus'])->name('clients.toggle');
        Route::post('/clients/{client}/rotate-secret', [ClientController::class, 'rotateSecret'])->name('clients.rotate-secret');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});

if (app()->environment('local')) {
    Route::get('/_preview-error/{code}', function (int $code) {
        $allowed = [401, 403, 404, 405, 419, 429, 500, 503];
        abort_unless(in_array($code, $allowed, true), 404);

        return response()->view("errors.{$code}", [], $code);
    })->whereNumber('code');
}
