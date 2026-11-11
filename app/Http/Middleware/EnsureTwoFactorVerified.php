<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->session()->get('two_factor_passed')) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Verificação em duas etapas pendente'], 403)
                : redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
