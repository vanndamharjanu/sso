<?php
/**
 * SSO UIN SAIZU - Starter Kit PHP Native (1 File, Tanpa Composer)
 * Mendukung OAuth 2.0 Authorization Code + PKCE (S256) + Proteksi State CSRF.
 *
 * Cara pakai singkat:
 *   require_once __DIR__ . '/UinSaizuSsoClient.php';
 *   $sso = new UinSaizuSsoClient([
 *       'base_url'      => 'https://sso.uinsaizu.ac.id',
 *       'client_id'     => 'ISI_CLIENT_ID',
 *       'client_secret' => 'ISI_CLIENT_SECRET', // kosongkan jika klien publik PKCE
 *       'redirect_uri'  => 'https://app-anda.uinsaizu.ac.id/sso-callback.php',
 *   ]);
 *   // Di login.php:    $sso->redirectToLogin();
 *   // Di callback.php: $user = $sso->handleCallback(); // berisi sub (UUID), nip, name, affiliations, pegawai
 */

class UinSaizuSsoClient
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;
    private string $scope;

    public function __construct(array $config)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->baseUrl = rtrim((string) ($config['base_url'] ?? ''), '/');
        $this->clientId = (string) ($config['client_id'] ?? '');
        $this->clientSecret = (string) ($config['client_secret'] ?? '');
        $this->redirectUri = (string) ($config['redirect_uri'] ?? '');
        $this->scope = (string) ($config['scope'] ?? 'userinfo');
    }

    public function redirectToLogin(): never
    {
        $state = bin2hex(random_bytes(20));
        $verifier = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $_SESSION['uinsaizu_sso_state'] = $state;
        $_SESSION['uinsaizu_sso_verifier'] = $verifier;

        $params = http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => $this->scope,
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ]);

        header('Location: ' . $this->baseUrl . '/oauth/authorize?' . $params);
        exit;
    }

    public function handleCallback(): array
    {
        $expectedState = (string) ($_SESSION['uinsaizu_sso_state'] ?? '');
        $verifier = (string) ($_SESSION['uinsaizu_sso_verifier'] ?? '');
        unset($_SESSION['uinsaizu_sso_state'], $_SESSION['uinsaizu_sso_verifier']);

        $receivedState = (string) ($_GET['state'] ?? '');
        $code = (string) ($_GET['code'] ?? '');

        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState) || $code === '') {
            throw new RuntimeException('Validasi state atau kode otorisasi SSO gagal.');
        }

        $tokenPayload = [
            'grant_type' => 'authorization_code',
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'code' => $code,
            'code_verifier' => $verifier,
        ];
        if ($this->clientSecret !== '') {
            $tokenPayload['client_secret'] = $this->clientSecret;
        }

        $tokenData = $this->httpJson('POST', $this->baseUrl . '/oauth/token', $tokenPayload);
        $accessToken = (string) ($tokenData['access_token'] ?? '');
        if ($accessToken === '') {
            throw new RuntimeException('Token akses SSO tidak diterima.');
        }

        $userInfo = $this->httpJson('GET', $this->baseUrl . '/api/userinfo', [], [
            'Authorization: Bearer ' . $accessToken,
        ]);

        if (empty($userInfo['sub']) || empty($userInfo['is_active'])) {
            throw new RuntimeException('Identitas SSO tidak aktif atau tidak valid.');
        }

        session_regenerate_id(true);

        return $userInfo;
    }

    public function logoutUrl(string $postLogoutRedirectUri): string
    {
        return $this->baseUrl . '/sso/logout?' . http_build_query([
            'client_id' => $this->clientId,
            'post_logout_redirect_uri' => $postLogoutRedirectUri,
        ]);
    }

    private function httpJson(string $method, string $url, array $form = [], array $headers = []): array
    {
        $ch = curl_init($url);
        $headers[] = 'Accept: application/json';

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form));
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false || $status >= 400) {
            throw new RuntimeException("Permintaan SSO gagal (HTTP {$status}): {$err}");
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            throw new RuntimeException('Respons JSON SSO tidak valid.');
        }

        return $decoded;
    }
}
