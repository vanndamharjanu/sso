<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Passport\Client;

class OAuthClient extends Client
{
    protected $casts = [
        'grant_types' => 'array',
        'scopes' => 'array',
        'redirect_uris' => 'array',
        'personal_access_client' => 'bool',
        'password_client' => 'bool',
        'revoked' => 'bool',
        'is_first_party' => 'bool',
        'allowed_affiliations' => 'array',
        'post_logout_redirect_uris' => 'array',
    ];

    public function skipsAuthorization(Authenticatable $user, array $scopes): bool
    {
        return (bool) $this->is_first_party;
    }

    public function allowsUser(User $user): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        $allowed = $this->allowed_affiliations;
        if (empty($allowed)) {
            return true;
        }

        return count(array_intersect($allowed, $user->activeAffiliationTypes())) > 0;
    }

    public function isAllowedPostLogoutUri(string $uri): bool
    {
        $uri = trim($uri);
        if ($uri === '' || ! filter_var($uri, FILTER_VALIDATE_URL)) {
            return false;
        }

        $allowedUris = array_filter(array_map('trim', $this->post_logout_redirect_uris ?? []));
        if (in_array($uri, $allowedUris, true)) {
            return true;
        }

        // Allow exact origin match against registered redirect_uris so clients can redirect back to /login
        $targetParts = parse_url($uri);
        if (! isset($targetParts['scheme'], $targetParts['host'])) {
            return false;
        }
        $targetOrigin = strtolower($targetParts['scheme'] . '://' . $targetParts['host'] . (isset($targetParts['port']) ? ':' . $targetParts['port'] : ''));

        foreach ($this->redirect_uris ?? [] as $redirectUri) {
            $parts = parse_url(trim((string) $redirectUri));
            if (! isset($parts['scheme'], $parts['host'])) {
                continue;
            }
            $origin = strtolower($parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : ''));
            if ($origin === $targetOrigin) {
                return true;
            }
        }

        return false;
    }
}
