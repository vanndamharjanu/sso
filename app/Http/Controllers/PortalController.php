<?php

namespace App\Http\Controllers;

use App\Models\AuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user()->load(['identifiers', 'affiliations']);

        $apps = OAuthClient::where('revoked', false)
            ->orderBy('name')
            ->get()
            ->filter(fn (OAuthClient $client) => $client->allowsUser($user) && ! empty($client->home_url))
            ->values();

        return view('portal.index', [
            'user' => $user,
            'apps' => $apps,
        ]);
    }

    public function account(Request $request): View
    {
        /** @var User $user */
        $user = $request->user()->load(['identifiers', 'affiliations']);

        $recentLogs = AuthAuditLog::with('client')
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('portal.account', [
            'user' => $user,
            'recentLogs' => $recentLogs,
        ]);
    }

    public function showPasswordForm(Request $request): RedirectResponse
    {
        return redirect()->route('portal.account')->with('open_password_modal', true);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user()->load('identifiers');

        $rules = [
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ];

        if (! $user->must_change_password && ! empty($user->password)) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validateWithBag('passwordUpdate', $rules, [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (isset($validated['current_password']) && ! Hash::check($validated['current_password'], (string) $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'], 'passwordUpdate');
        }

        $nip = $user->primaryNip();
        if ($nip && $validated['password'] === $nip) {
            return back()->withErrors(['password' => 'Kata sandi baru tidak boleh sama dengan NIP Anda.'], 'passwordUpdate');
        }

        if (! empty($user->password) && Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi baru harus berbeda dari kata sandi lama.'], 'passwordUpdate');
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ])->save();

        $request->session()->regenerate();
        AuthAuditLog::record('password_changed', $user, $nip, null, [], $request);

        return back()->with('status', 'Kata sandi SSO berhasil diperbarui.');
    }
}
