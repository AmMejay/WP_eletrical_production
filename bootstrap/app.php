<?php

use App\Http\Middleware\LoginEletricista;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\ElectricianLogin;
use App\Http\Middleware\UserLogin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Aplica o 2FA a TODAS as rotas web: usuário logado sem código validado volta para a tela do código.
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureTwoFactorVerified::class);

        $middleware->alias([
            'Electrician_login' => ElectricianLogin::class,
            'User_login' => UserLogin::class,
            'two_factor' => \App\Http\Middleware\EnsureTwoFactorVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
