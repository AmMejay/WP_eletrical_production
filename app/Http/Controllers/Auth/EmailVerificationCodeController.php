<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmailVerificationCodeController extends Controller
{
    public function show(Request $request): RedirectResponse|View
    {
        return $request->session()->get('two_factor_passed')
            ? redirect()->route('dashboard')
            : view('auth.verify-code');
    }

    public function check(Request $request): RedirectResponse
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = $request->user();
        $key = 'two-factor:' . $user->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Muitas tentativas. Tente novamente em ' . RateLimiter::availableIn($key) . ' segundos.',
            ]);
        }

        $valid = $user->verification_code
            && $user->verification_code_expires_at?->isFuture()
            && Hash::check($request->input('code'), $user->verification_code);

        if (! $valid) {
            RateLimiter::hit($key, 300);

            return back()->withErrors(['code' => 'O código de verificação é inválido ou expirou.']);
        }

        RateLimiter::clear($key);

        $user->forceFill(['verification_code' => null, 'verification_code_expires_at' => null])->save();

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        $request->session()->regenerate();
        $request->session()->put('two_factor_passed', true);

        return redirect()->intended(
            $user->role === 'electrician' ? route('dashboard.eletricista') : route('dashboard', absolute: false)
        );
    }
}
