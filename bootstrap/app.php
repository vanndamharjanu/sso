<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureClientAffiliationAccess;
use App\Http\Middleware\EnsureUserActive;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\VerifySyncToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES', '127.0.0.1,::1');
        $middleware->trustProxies(
            at: $trustedProxies === '*' ? '*' : array_values(array_filter(array_map('trim', explode(',', (string) $trustedProxies)))),
        );
        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', EnsureClientAffiliationAccess::class);
        $middleware->alias([
            'active' => EnsureUserActive::class,
            'admin' => EnsureAdmin::class,
            'sync.token' => VerifySyncToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
