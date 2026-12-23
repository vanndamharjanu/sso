<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use App\Models\UserAffiliation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Passport\ClientRepository;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = OAuthClient::query()->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $revoked = $request->query('status') === 'revoked';
            $query->where('revoked', $revoked);
        }

        $clients = $query->paginate(50)->withQueryString();

        return view('admin.clients.index', [
            'clients' => $clients,
            'affiliationTypes' => UserAffiliation::ALLOWED_TYPES,
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.form', [
            'client' => new OAuthClient(['is_first_party' => true, 'allowed_affiliations' => ['pegawai']]),
            'affiliationTypes' => UserAffiliation::ALLOWED_TYPES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, ClientRepository $clientRepository): RedirectResponse
    {
        $validated = $this->validateClient($request);
        $redirectUris = $this->parseAndValidateUrls($validated['redirect_uris'], true);
        $logoutUris = $this->parseAndValidateUrls((string) ($validated['post_logout_redirect_uris'] ?? ''), false);

        if (empty($redirectUris)) {
            return back()->withErrors(['redirect_uris' => 'Minimal satu Redirect URI yang valid (http/https) wajib diisi.'])->withInput();
        }

        $confidential = ! $request->boolean('is_public');
        $client = $clientRepository->createAuthorizationCodeGrantClient(
            name: $validated['name'],
            redirectUris: $redirectUris,
            confidential: $confidential,
            user: null,
        );

        $plainSecret = $client->plainSecret;

        $client->forceFill([
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'home_url' => $validated['home_url'] ?? null,
            'is_first_party' => $request->boolean('is_first_party'),
            'allowed_affiliations' => array_values($validated['allowed_affiliations'] ?? []),
            'post_logout_redirect_uris' => $logoutUris,
            'owner_contact' => $validated['owner_contact'] ?? null,
        ])->save();

        return redirect()->route('admin.clients.index')
            ->with('status', "Aplikasi {$client->name} berhasil didaftarkan.")
            ->with('new_client_credentials', [
                'name' => $client->name,
                'client_id' => $client->id,
                'client_secret' => $plainSecret,
                'redirect_uris' => $redirectUris,
            ]);
    }

    public function edit(OAuthClient $client): View
    {
        return view('admin.clients.form', [
            'client' => $client,
            'affiliationTypes' => UserAffiliation::ALLOWED_TYPES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, OAuthClient $client): RedirectResponse
    {
        $validated = $this->validateClient($request, $client->id);
        $redirectUris = $this->parseAndValidateUrls($validated['redirect_uris'], true);
        $logoutUris = $this->parseAndValidateUrls((string) ($validated['post_logout_redirect_uris'] ?? ''), false);

        if (empty($redirectUris)) {
            return back()->withErrors(['redirect_uris' => 'Minimal satu Redirect URI yang valid (http/https) wajib diisi.'])->withInput();
        }

        $client->forceFill([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'home_url' => $validated['home_url'] ?? null,
            'redirect_uris' => $redirectUris,
            'is_first_party' => $request->boolean('is_first_party'),
            'allowed_affiliations' => array_values($validated['allowed_affiliations'] ?? []),
            'post_logout_redirect_uris' => $logoutUris,
            'owner_contact' => $validated['owner_contact'] ?? null,
        ])->save();

        return redirect()->route('admin.clients.index')
            ->with('status', "Pengaturan aplikasi {$client->name} berhasil diperbarui.");
    }

    public function toggleStatus(OAuthClient $client): RedirectResponse
    {
        $client->forceFill(['revoked' => ! $client->revoked])->save();

        $label = $client->revoked ? 'dinonaktifkan' : 'diaktifkan kembali';

        return back()->with('status', "Aplikasi {$client->name} berhasil {$label}.");
    }

    public function rotateSecret(OAuthClient $client): RedirectResponse
    {
        if (! $client->confidential()) {
            return back()->withErrors(['client' => 'Aplikasi publik (PKCE tanpa secret) tidak memiliki client secret.']);
        }

        $newSecret = Str::random(40);
        $client->secret = $newSecret;
        $client->save();

        return redirect()->route('admin.clients.index')
            ->with('status', "Client Secret untuk {$client->name} berhasil diperbarui. Salin sekarang karena tidak ditampilkan ulang.")
            ->with('new_client_credentials', [
                'name' => $client->name,
                'client_id' => $client->id,
                'client_secret' => $newSecret,
                'redirect_uris' => $client->redirect_uris,
            ]);
    }

    private function validateClient(Request $request, ?string $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash', 'max:80', 'unique:oauth_clients,slug' . ($ignoreId ? ',' . $ignoreId . ',id' : '')],
            'description' => ['nullable', 'string', 'max:255'],
            'home_url' => ['nullable', 'url:http,https', 'max:255'],
            'redirect_uris' => ['required', 'string'],
            'post_logout_redirect_uris' => ['nullable', 'string'],
            'allowed_affiliations' => ['nullable', 'array'],
            'allowed_affiliations.*' => ['in:' . implode(',', UserAffiliation::ALLOWED_TYPES)],
            'owner_contact' => ['nullable', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama aplikasi wajib diisi.',
            'redirect_uris.required' => 'Redirect URI wajib diisi.',
            'home_url.url' => 'URL beranda harus diawali http:// atau https://.',
        ]);
    }

    private function parseAndValidateUrls(string $raw, bool $required): array
    {
        $lines = preg_split('/[\r\n,]+/', $raw) ?: [];
        $urls = [];

        foreach ($lines as $line) {
            $url = trim($line);
            if ($url === '') {
                continue;
            }
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL)) {
                $urls[] = $url;
            }
        }

        return array_values(array_unique($urls));
    }
}
