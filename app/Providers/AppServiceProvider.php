<?php

namespace App\Providers;

use App\Models\OAuthClient;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Carbon\Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Passport::useClientModel(OAuthClient::class);
        Passport::tokensCan([
            'userinfo' => 'Membaca identitas dasar (UUID, NIP/NIM, nama, email, unit kerja, afiliasi)',
        ]);
        Passport::defaultScopes(['userinfo']);
        Passport::tokensExpireIn(now()->addHour());
        Passport::refreshTokensExpireIn(now()->addDays(14));
        Passport::authorizationView('sso.authorize');
    }
}
