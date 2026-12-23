<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuthAuditLog;
use App\Models\User;
use App\Models\UserAffiliation;
use App\Models\UserIdentifier;
use App\Services\IdentitySyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['identifiers', 'affiliations'])->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $normalized = UserIdentifier::normalize($search);
            $query->where(function ($q) use ($search, $normalized): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('uuid', $search)
                    ->orWhereHas('identifiers', function ($iq) use ($normalized): void {
                        $iq->where('value', 'like', "%{$normalized}%")
                            ->where('type', '!=', UserIdentifier::TYPE_NIK_HASH);
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('affiliation')) {
            $affType = $request->query('affiliation');
            $query->whereHas('affiliations', fn ($aq) => $aq->where('affiliation_type', $affType));
        }

        $perPage = in_array((int) $request->query('per_page'), [25, 50, 100], true)
            ? (int) $request->query('per_page')
            : 50;

        $users = $query->paginate($perPage)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'affiliationTypes' => UserAffiliation::ALLOWED_TYPES,
            'perPage' => $perPage,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.users.index')->with('open_create_user_modal', true);
    }

    public function store(Request $request, IdentitySyncService $syncService): RedirectResponse
    {
        $validated = $request->validateWithBag('createUser', [
            'name' => ['required', 'string', 'max:255'],
            'identifier_code' => ['required', 'string', 'max:50'],
            'affiliation_type' => ['required', 'in:pegawai,mahasiswa,alumni,eksternal'],
            'sub_type' => ['nullable', 'string', 'max:40'],
            'unit_name' => ['nullable', 'string', 'max:191'],
            'position_title' => ['nullable', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
            'is_admin' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'identifier_code.required' => 'NIP atau NIM wajib diisi.',
            'password.min' => 'Kata sandi awal minimal 8 karakter.',
        ]);

        $code = UserIdentifier::normalize($validated['identifier_code']);
        $isMahasiswa = $validated['affiliation_type'] === UserAffiliation::TYPE_MAHASISWA;

        try {
            $result = $syncService->syncFromSource('manual', $validated['affiliation_type'], [
                'source_record_id' => 'manual:' . $code,
                'name' => $validated['name'],
                $isMahasiswa ? 'nim' : 'nip' => $code,
                'email' => $validated['email'] ?? null,
                'password_plain' => $validated['password'],
                'is_active' => true,
                'is_admin' => $request->boolean('is_admin') && ! $isMahasiswa,
                'must_change_password' => true,
                'affiliation' => [
                    'sub_type' => $validated['sub_type'] ?: ($isMahasiswa ? 'S1' : 'PNS'),
                    'status' => 'active',
                    'unit_name' => $validated['unit_name'] ?? null,
                    'position_title' => $validated['position_title'] ?? null,
                ],
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors(['identifier_code' => $e->getMessage()], 'createUser')->withInput();
        }

        return redirect()->route('admin.users.show', $result['user'])
            ->with('status', "Akun SSO untuk {$result['user']->name} berhasil disimpan.");
    }

    public function show(User $user): View
    {
        $user->load(['identifiers', 'affiliations']);
        $logs = AuthAuditLog::with('client')
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->limit(25)
            ->get();

        return view('admin.users.show', [
            'user' => $user,
            'logs' => $logs,
        ]);
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $nextStatus = $user->status === User::STATUS_ACTIVE
            ? User::STATUS_SUSPENDED
            : User::STATUS_ACTIVE;

        $user->forceFill(['status' => $nextStatus])->save();

        if ($nextStatus !== User::STATUS_ACTIVE) {
            $user->tokens()->update(['revoked' => true]);
        }

        AuthAuditLog::record(
            event: $nextStatus === User::STATUS_ACTIVE ? 'user_activated' : 'user_suspended',
            user: $user,
            identifierUsed: $user->primaryNip() ?? $user->primaryNim(),
            context: ['actor_id' => $request->user()->id],
            request: $request,
        );

        $label = $nextStatus === User::STATUS_ACTIVE ? 'diaktifkan kembali' : 'ditangguhkan';

        return back()->with('status', "Akun {$user->name} berhasil {$label}.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'max:255'],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user->forceFill([
            'password' => Hash::make($validated['new_password']),
            'must_change_password' => true,
            'password_changed_at' => now(),
        ])->save();

        AuthAuditLog::record(
            event: 'password_reset_by_admin',
            user: $user,
            identifierUsed: $user->primaryNip() ?? $user->primaryNim(),
            context: ['actor_id' => $request->user()->id],
            request: $request,
        );

        return back()->with('status', "Kata sandi untuk {$user->name} berhasil direset. Pengguna akan diminta mengganti sandi saat masuk berikutnya.");
    }
}
