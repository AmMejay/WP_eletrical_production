<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('auth.two_factor_enabled')
            && $request->user()
            && ! $request->session()->get('two_factor_passed')
            && ! $request->routeIs('verification.notice', 'verification.check', 'verification.send', 'logout')) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Verificação em duas etapas pendente'], 403)
                : redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
