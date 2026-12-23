<?php

namespace App\Http\Middleware;

use App\Models\AuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientAffiliationAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('oauth/authorize')) {
            return $next($request);
        }

        /** @var User|null $user */
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $clientId = trim((string) $request->query('client_id', $request->input('client_id', '')));
        if ($clientId === '') {
            return $next($request);
        }

        $client = OAuthClient::find($clientId);
        if (! $client || $client->revoked) {
            return $next($request);
        }

        if (! $client->allowsUser($user)) {
            AuthAuditLog::record(
                event: 'affiliation_denied',
                user: $user,
                identifierUsed: $user->primaryNip() ?? $user->primaryNim(),
                clientId: $client->id,
                context: [
                    'allowed_affiliations' => $client->allowed_affiliations,
                    'user_affiliations' => $user->activeAffiliationTypes(),
                ],
                request: $request,
            );

            return response()->view('sso.access-denied', [
                'client' => $client,
                'user' => $user,
            ], 403);
        }

        if ($request->isMethod('get')) {
            AuthAuditLog::record(
                event: 'oauth_authorized',
                user: $user,
                identifierUsed: $user->primaryNip() ?? $user->primaryNim(),
                clientId: $client->id,
                context: [],
                request: $request,
            );
        }

        return $next($request);
    }
}
