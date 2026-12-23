<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use App\Models\UserIdentifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const DUMMY_BCRYPT = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('portal.index');
        }

        $targetClient = $this->resolveTargetClient($request);

        return view('auth.login', [
            'googleEnabled' => GoogleAuthController::isConfigured(),
            'targetClient' => $targetClient,
        ]);
    }

    private function resolveTargetClient(Request $request): ?OAuthClient
    {
        $clientId = trim((string) $request->query('client_id', ''));
        if ($clientId === '') {
            $intended = (string) $request->session()->get('url.intended', '');
            $query = parse_url($intended, PHP_URL_QUERY);
            if (is_string($query)) {
                parse_str($query, $params);
                $clientId = trim((string) ($params['client_id'] ?? ''));
            }
        }

        if ($clientId === '') {
            return null;
        }

        return OAuthClient::where('id', $clientId)->where('revoked', false)->first();
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $normalizedNip = UserIdentifier::normalize($validated['nip']);
        $ip = (string) $request->ip();
        $ipKey = 'sso_login:' . strtolower($normalizedNip) . '|' . $ip;
        $accountKey = 'sso_login_id:' . strtolower($normalizedNip);

        if (RateLimiter::tooManyAttempts($ipKey, 5) || RateLimiter::tooManyAttempts($accountKey, 15)) {
            $seconds = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($accountKey));
            $minutes = max(1, (int) ceil($seconds / 60));

            AuthAuditLog::record('login_rate_limited', null, $normalizedNip, null, ['seconds' => $seconds], $request);

            return back()
                ->withErrors(['nip' => "Terlalu banyak percobaan gagal. Silakan tunggu {$minutes} menit lagi."])
                ->onlyInput('nip');
        }

        // Login hanya menerima identifier NIP / NUP / NIM yang terdaftar (bukan email atau username bebas)
        $identifier = UserIdentifier::with('user')
            ->whereIn('type', [
                UserIdentifier::TYPE_NIP,
                UserIdentifier::TYPE_NUP,
                UserIdentifier::TYPE_NIM,
            ])
            ->where('value', $normalizedNip)
            ->where('is_login_allowed', true)
            ->whereIn('status', [UserIdentifier::STATUS_ACTIVE, UserIdentifier::STATUS_HISTORICAL])
            ->first();

        /** @var User|null $user */
        $user = $identifier?->user;
        $passwordOk = $user && ! empty($user->password)
            ? Hash::check($validated['password'], $user->password)
            : Hash::check($validated['password'], self::DUMMY_BCRYPT) && false;

        if (! $user || ! $passwordOk) {
            RateLimiter::hit($ipKey, 120);
            RateLimiter::hit($accountKey, 300);

            AuthAuditLog::record('login_failed', $user, $normalizedNip, null, [], $request);

            return back()
                ->withErrors(['nip' => 'NIP atau kata sandi tidak sesuai.'])
                ->onlyInput('nip');
        }

        if (! $user->isActive()) {
            RateLimiter::hit($ipKey, 120);
            AuthAuditLog::record('login_blocked', $user, $normalizedNip, null, ['status' => $user->status], $request);

            return back()
                ->withErrors(['nip' => 'Akun SSO Anda sedang tidak aktif. Silakan hubungi Administrator.'])
                ->onlyInput('nip');
        }

        $targetClient = $this->resolveTargetClient($request);

        RateLimiter::clear($ipKey);
        RateLimiter::clear($accountKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();
        AuthAuditLog::record('login_success', $user, $normalizedNip, $targetClient?->id, ['method' => 'nip'], $request);

        if ($user->must_change_password) {
            return redirect()->route('portal.password')
                ->with('warning', 'Demi keamanan akun, silakan perbarui kata sandi Anda terlebih dahulu.');
        }

        return redirect()->intended(route('portal.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user();
        if ($user) {
            AuthAuditLog::record('logout', $user, $user->primaryNip() ?? $user->primaryNim(), null, [], $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari SSO UIN SAIZU.');
    }

    public function ssoLogout(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user();
        $clientId = trim((string) $request->query('client_id', ''));
        $postLogoutUri = trim((string) $request->query('post_logout_redirect_uri', ''));

        if ($user) {
            AuthAuditLog::record('sso_logout', $user, $user->primaryNip() ?? $user->primaryNim(), $clientId ?: null, [], $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($postLogoutUri !== '') {
            $client = $clientId !== '' ? OAuthClient::where('id', $clientId)->where('revoked', false)->first() : null;

            if ($client && $client->isAllowedPostLogoutUri($postLogoutUri)) {
                return redirect()->away($postLogoutUri);
            }

            // Jika client_id tidak dikirim, cocokkan terhadap daftar post_logout_redirect_uris aplikasi aktif
            if (! $client) {
                $matched = OAuthClient::where('revoked', false)->get()
                    ->first(fn (OAuthClient $c) => $c->isAllowedPostLogoutUri($postLogoutUri));
                if ($matched) {
                    return redirect()->away($postLogoutUri);
                }
            }
        }

        return redirect()->route('login')->with('status', 'Sesi SSO Anda telah diakhiri.');
    }
}
