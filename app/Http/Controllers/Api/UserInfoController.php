<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user('api');
        if (! $user || ! $user->isActive()) {
            return response()->json([
                'error' => 'account_inactive',
                'message' => 'Akun SSO tidak aktif.',
            ], 403);
        }

        $token = $user->currentAccessToken();
        $client = $token && isset($token->client_id)
            ? OAuthClient::find($token->client_id)
            : null;

        if ($client && ! $client->allowsUser($user)) {
            return response()->json([
                'error' => 'affiliation_denied',
                'message' => 'Afiliasi akun Anda tidak diizinkan mengakses aplikasi ini.',
            ], 403);
        }

        return response()->json($user->toUserInfoClaims());
    }
}
