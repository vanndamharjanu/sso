<?php

use App\Models\AuthAuditLog;
use App\Models\PasswordResetOtp;
use Illuminate\Support\Facades\Schedule;

// Bersihkan kode OTP reset sandi kedaluwarsa lebih dari 24 jam
Schedule::call(function (): void {
    PasswordResetOtp::where('created_at', '<', now()->subDay())->delete();
})->name('sso-prune-expired-otps')->dailyAt('02:30')->withoutOverlapping();

// Bersihkan token & auth code OAuth2 Passport yang sudah kedaluwarsa atau dicabut
Schedule::command('passport:purge')->dailyAt('02:45')->withoutOverlapping();

// Pangkas log audit autentikasi lebih dari 180 hari agar ukuran tabel tetap terkendali
Schedule::call(function (): void {
    AuthAuditLog::where('created_at', '<', now()->subDays(180))->delete();
})->name('sso-prune-old-audit-logs')->dailyAt('03:00')->withoutOverlapping();
