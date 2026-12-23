<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpResetPasswordMail;
use App\Models\AuthAuditLog;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    private const MAX_OTP_ATTEMPTS = 5;
    private const OTP_TTL_MINUTES = 5;
    private const OTP_COOLDOWN_SECONDS = 60;
    private const RESET_TOKEN_TTL_MINUTES = 15;

    public function showFormEmail(): View
    {
        return view('auth.passwords.email');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:191'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $ip = (string) $request->ip();
        $ipKey = 'sso_otp_send_ip:' . $ip;
        if (RateLimiter::tooManyAttempts($ipKey, 10)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($ipKey) / 60));

            return back()->withErrors([
                'email' => "Terlalu banyak permintaan kode OTP. Silakan coba lagi dalam {$minutes} menit.",
            ])->withInput();
        }
        RateLimiter::hit($ipKey, 600);

        $email = mb_strtolower(trim($validated['email']));

        $recent = PasswordResetOtp::where('email', $email)
            ->where('created_at', '>', now()->subSeconds(self::OTP_COOLDOWN_SECONDS))
            ->latest('id')
            ->first();

        if ($recent) {
            $wait = max(1, self::OTP_COOLDOWN_SECONDS - (int) now()->diffInSeconds($recent->created_at));

            return back()->withErrors([
                'email' => "Harap tunggu {$wait} detik lagi sebelum meminta kode OTP baru.",
            ])->withInput();
        }

        $user = User::whereRaw('LOWER(TRIM(email)) = ?', [$email])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Alamat email tersebut tidak terdaftar pada akun SSO UIN SAIZU.',
            ])->withInput();
        }

        if (! $user->isActive()) {
            return back()->withErrors([
                'email' => 'Akun SSO dengan email tersebut sedang tidak aktif. Silakan hubungi Administrator.',
            ])->withInput();
        }

        PasswordResetOtp::where('email', $email)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otpRecord = PasswordResetOtp::create([
            'email' => $email,
            'otp_hash' => PasswordResetOtp::hashValue($otpCode),
            'attempts' => 0,
            'is_used' => false,
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
        ]);

        try {
            Mail::to($email)->send(new OtpResetPasswordMail($otpCode, $user->name));
        } catch (\Throwable $e) {
            $otpRecord->update(['is_used' => true]);
            Log::error('Gagal mengirim email OTP reset kata sandi SSO: ' . $e->getMessage(), ['email' => $email]);

            return back()->withErrors([
                'email' => 'Gagal mengirim email OTP saat ini. Silakan coba beberapa saat lagi atau hubungi Administrator.',
            ])->withInput();
        }

        AuthAuditLog::record('password_otp_requested', $user, $user->primaryNip() ?? $email, null, [], $request);

        $request->session()->put(['reset_email' => $email, 'otp_sent_at' => now()->timestamp]);

        return redirect()->route('password.otp.form')
            ->with('status', 'Kode OTP 6 digit telah dikirimkan ke email Anda. Silakan periksa kotak masuk atau folder spam.');
    }

    public function showFormOtp(Request $request): View|RedirectResponse
    {
        $email = (string) $request->session()->get('reset_email', '');
        if ($email === '') {
            return redirect()->route('password.request');
        }

        return view('auth.passwords.otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $email = mb_strtolower(trim((string) $request->session()->get('reset_email', '')));
        if ($email === '') {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi telah berakhir. Silakan masukkan email Anda kembali.']);
        }

        $ip = (string) $request->ip();
        $emailKey = 'sso_otp_verify_email:' . sha1($email);
        $ipKey = 'sso_otp_verify_ip:' . $ip;

        if (RateLimiter::tooManyAttempts($emailKey, self::MAX_OTP_ATTEMPTS) || RateLimiter::tooManyAttempts($ipKey, 15)) {
            $seconds = max(RateLimiter::availableIn($emailKey), RateLimiter::availableIn($ipKey));
            $minutes = max(1, (int) ceil($seconds / 60));

            return back()->withErrors([
                'otp' => "Terlalu banyak percobaan verifikasi gagal. Silakan tunggu {$minutes} menit atau minta kode OTP baru.",
            ]);
        }

        $latestOtp = PasswordResetOtp::where('email', $email)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        $inputHash = PasswordResetOtp::hashValue((string) $validated['otp']);
        $isMatch = $latestOtp && hash_equals($latestOtp->otp_hash, $inputHash);

        if (! $isMatch) {
            RateLimiter::hit($emailKey, 900);
            RateLimiter::hit($ipKey, 900);

            if ($latestOtp) {
                $latestOtp->increment('attempts');
                if ($latestOtp->attempts >= self::MAX_OTP_ATTEMPTS) {
                    $latestOtp->update(['is_used' => true]);
                    $request->session()->forget(['reset_email', 'reset_token', 'otp_sent_at']);

                    return redirect()->route('password.request')->withErrors([
                        'email' => 'Kode OTP telah hangus karena terlalu banyak percobaan salah. Silakan minta kode OTP baru.',
                    ]);
                }

                $remaining = max(0, self::MAX_OTP_ATTEMPTS - $latestOtp->attempts);

                return back()->withErrors([
                    'otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$remaining} kali.",
                ]);
            }

            return back()->withErrors([
                'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan minta kode baru.',
            ]);
        }

        RateLimiter::clear($emailKey);

        $resetToken = Str::random(64);
        $latestOtp->update([
            'is_used' => true,
            'token_hash' => PasswordResetOtp::hashValue($resetToken),
        ]);

        $request->session()->regenerate();
        $request->session()->put([
            'reset_email' => $email,
            'reset_token' => $resetToken,
        ]);

        return redirect()->route('password.reset.form')
            ->with('status', 'Kode OTP berhasil diverifikasi. Silakan buat kata sandi baru Anda.');
    }

    public function showFormReset(Request $request): View|RedirectResponse
    {
        $email = (string) $request->session()->get('reset_email', '');
        $token = (string) $request->session()->get('reset_token', '');

        if ($email === '' || $token === '') {
            return redirect()->route('password.request');
        }

        return view('auth.passwords.reset', ['email' => $email]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = mb_strtolower(trim((string) $request->session()->get('reset_email', '')));
        $token = (string) $request->session()->get('reset_token', '');

        if ($email === '' || $token === '') {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset kata sandi tidak valid atau sudah kedaluwarsa.']);
        }

        $tokenHash = PasswordResetOtp::hashValue($token);
        $record = PasswordResetOtp::where('email', $email)
            ->where('token_hash', $tokenHash)
            ->where('is_used', true)
            ->where('updated_at', '>=', now()->subMinutes(self::RESET_TOKEN_TTL_MINUTES))
            ->first();

        if (! $record) {
            $request->session()->forget(['reset_email', 'reset_token', 'otp_sent_at']);

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset kata sandi sudah kedaluwarsa. Silakan ulangi permintaan OTP.']);
        }

        $user = User::with('identifiers')->whereRaw('LOWER(TRIM(email)) = ?', [$email])->first();
        if (! $user || ! $user->isActive()) {
            $record->update(['token_hash' => null]);
            $request->session()->forget(['reset_email', 'reset_token', 'otp_sent_at']);

            return redirect()->route('password.request')
                ->withErrors(['email' => 'Akun pengguna tidak ditemukan atau tidak aktif.']);
        }

        $nip = $user->primaryNip();
        if ($nip && $validated['password'] === $nip) {
            return back()->withErrors(['password' => 'Kata sandi baru tidak boleh sama dengan NIP Anda.']);
        }

        if (! empty($user->password) && Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi baru harus berbeda dari kata sandi lama.']);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
            'remember_token' => Str::random(60),
        ])->save();

        // Cabut token OAuth lama setelah reset kata sandi demi keamanan
        $user->tokens()->update(['revoked' => true]);
        $record->update(['token_hash' => null]);

        AuthAuditLog::record('password_reset_self', $user, $nip ?? $email, null, [], $request);

        $request->session()->forget(['reset_email', 'reset_token', 'otp_sent_at']);
        $request->session()->regenerate();

        return redirect()->route('login')
            ->with('status', 'Kata sandi SSO berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }
}
