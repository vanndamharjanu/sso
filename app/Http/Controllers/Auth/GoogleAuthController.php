<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuthAuditLog;
use App\Models\User;
use App\Models\UserIdentifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;

class GoogleAuthController extends Controller
{
    public static function isConfigured(): bool
    {
        return ! empty(config('services.google_auth.client_id'))
            && ! empty(config('services.google_auth.client_secret'));
    }

    private function provider(): GoogleProvider
    {
        $cfg = config('services.google_auth');
        $redirect = (string) ($cfg['redirect'] ?? '/auth/google/callback');
        if (str_starts_with($redirect, '/')) {
            $redirect = url($redirect);
        }

        return Socialite::buildProvider(GoogleProvider::class, [
            'client_id' => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect' => $redirect,
        ]);
    }

    public function redirect(): RedirectResponse
    {
        if (! self::isConfigured()) {
            return redirect()->route('login')->withErrors([
                'nip' => 'Login dengan Google belum dikonfigurasi oleh Administrator.',
            ]);
        }

        return $this->provider()
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! self::isConfigured()) {
            return redirect()->route('login')->withErrors([
                'nip' => 'Login dengan Google belum dikonfigurasi oleh Administrator.',
            ]);
        }

        try {
            $googleUser = $this->provider()->user();
        } catch (\Throwable $e) {
            Log::warning('SSO Google callback gagal: ' . $e->getMessage());

            return redirect()->route('login')->withErrors([
                'nip' => 'Autentikasi Google dibatalkan atau kedaluwarsa. Silakan coba lagi.',
            ]);
        }

        $emailVerified = filter_var(data_get($googleUser->user, 'email_verified', false), FILTER_VALIDATE_BOOLEAN);
        $googleEmail = mb_strtolower(trim((string) $googleUser->getEmail()));
        $googleId = trim((string) $googleUser->getId());

        if (! $emailVerified || $googleEmail === '' || $googleId === '') {
            return redirect()->route('login')->withErrors([
                'nip' => 'Akun Google tidak memiliki email terverifikasi yang valid.',
            ]);
        }

        // 1. Cari dari google_id yang sudah tertaut di user_identifiers
        $googleRow = UserIdentifier::with('user')
            ->where('type', UserIdentifier::TYPE_GOOGLE_ID)
            ->where('value', $googleId)
            ->where('status', UserIdentifier::STATUS_ACTIVE)
            ->first();

        /** @var User|null $user */
        $user = $googleRow?->user;

        // 2. Fallback cocokkan ke email terdaftar pada akun SSO
        if (! $user) {
            $user = User::where('email', $googleEmail)->first();
            if ($user) {
                UserIdentifier::updateOrCreate(
                    ['type' => UserIdentifier::TYPE_GOOGLE_ID, 'value' => $googleId],
                    [
                        'user_id' => $user->id,
                        'is_primary' => true,
                        'is_login_allowed' => true,
                        'status' => UserIdentifier::STATUS_ACTIVE,
                        'source_system' => 'google',
                        'verified_at' => now(),
                    ],
                );
            }
        }

        if (! $user) {
            AuthAuditLog::record('login_google_unmatched', null, $googleEmail, null, [], $request);

            return redirect()->route('login')->withErrors([
                'nip' => "Email {$googleEmail} belum terdaftar pada akun SSO UIN SAIZU.",
            ]);
        }

        if (! $user->isActive()) {
            AuthAuditLog::record('login_blocked', $user, $googleEmail, null, ['method' => 'google'], $request);

            return redirect()->route('login')->withErrors([
                'nip' => 'Akun SSO Anda sedang tidak aktif. Silakan hubungi Administrator.',
            ]);
        }

        Auth::login($user, false);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        AuthAuditLog::record('login_success', $user, $user->primaryNip() ?? $googleEmail, null, ['method' => 'google'], $request);

        return redirect()->intended(route('portal.index'));
    }
}
