# Panduan Integrasi Multi-Stack SSO UIN SAIZU

SSO UIN SAIZU menggunakan standar **OAuth 2.0 Authorization Code + PKCE (S256)** dengan tiga endpoint utama:

- Authorize: `GET {SSO_BASE_URL}/oauth/authorize`
- Token: `POST {SSO_BASE_URL}/oauth/token`
- Profil Identitas: `GET {SSO_BASE_URL}/api/userinfo` (Header `Authorization: Bearer <access_token>`)
- Central Logout: `GET {SSO_BASE_URL}/sso/logout?client_id={CLIENT_ID}&post_logout_redirect_uri={URL}`

## Aturan Wajib Semua Aplikasi Klien

1. Simpan kolom `sso_uuid` (`CHAR(36)` UNIQUE NULLABLE) pada tabel `users` aplikasi Anda untuk menyimpan nilai `sub`.
2. Saat callback pertama kali, cocokkan user dengan `sso_uuid` lebih dulu, lalu fallback ke `nip` (atau `nim`) untuk *auto-linking*. Jangan pernah mengganti user lama menjadi akun baru hanya karena NIP berubah.
3. Selalu kirim dan verifikasi `state` (anti-CSRF) serta `code_challenge` / `code_verifier` (PKCE S256).
4. Hak akses menu dan role spesifik aplikasi tetap diatur di database aplikasi masing-masing.

## Contoh per Tech Stack

### 1. PHP Native (dan CodeIgniter 3/4)
Salin file `starter-kits/php-native/UinSaizuSsoClient.php` ke proyek Anda (tanpa Composer):

```php
// login-sso.php
require_once 'UinSaizuSsoClient.php';
$sso = new UinSaizuSsoClient([
    'base_url'      => 'https://sso.uinsaizu.ac.id',
    'client_id'     => getenv('SSO_CLIENT_ID'),
    'client_secret' => getenv('SSO_CLIENT_SECRET'),
    'redirect_uri'  => 'https://app.uinsaizu.ac.id/sso-callback.php',
]);
$sso->redirectToLogin();

// sso-callback.php
$user = $sso->handleCallback();
// Gunakan $user['sub'] sebagai kunci permanen, $user['nip'], $user['name'], $user['affiliations']
```

Di **CodeIgniter 4**, bungkus `UinSaizuSsoClient` di dalam `App\Libraries\UinSaizuSsoClient` dan panggil dari `AuthController::sso()` serta `AuthController::ssoCallback()`.

### 2. Laravel (Socialite)
Lihat implementasi referensi langsung di SIM-OKH:
- `app/Services/SsoUinSaizuProvider.php`
- `app/Http/Controllers/Auth/SsoAuthController.php`

### 3. Node.js (Express + fetch bawaan Node 20+)
```js
import crypto from 'node:crypto';

// 1. Redirect: simpan state & verifier di httpOnly session cookie, lalu redirect ke /oauth/authorize
// 2. Callback: verifikasi state, POST /oauth/token (x-www-form-urlencoded), lalu GET /api/userinfo
const tokenRes = await fetch(`${process.env.SSO_BASE_URL}/oauth/token`, {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded', Accept: 'application/json' },
  body: new URLSearchParams({
    grant_type: 'authorization_code',
    client_id: process.env.SSO_CLIENT_ID,
    client_secret: process.env.SSO_CLIENT_SECRET,
    redirect_uri: process.env.SSO_REDIRECT_URI,
    code,
    code_verifier: verifier,
  }),
});
const { access_token } = await tokenRes.json();
const user = await fetch(`${process.env.SSO_BASE_URL}/api/userinfo`, {
  headers: { Authorization: `Bearer ${access_token}`, Accept: 'application/json' },
}).then((r) => r.json());
```

### 4. Rust (Axum / Actix + `oauth2` crate)
Gunakan `oauth2::basic::BasicClient` dengan:
- `AuthUrl`: `{SSO_BASE_URL}/oauth/authorize`
- `TokenUrl`: `{SSO_BASE_URL}/oauth/token`
- `PkceCodeChallenge::new_random_sha256()`
- Setelah tukar token, panggil `reqwest::Client::new().get("{SSO_BASE_URL}/api/userinfo").bearer_auth(token)`.
