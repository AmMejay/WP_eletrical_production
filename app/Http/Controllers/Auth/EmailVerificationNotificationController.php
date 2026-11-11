<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Resend the 2FA verification code.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->session()->get('two_factor_passed')) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendTwoFactorCode();

        return back()->with('status', 'verification-link-sent');
    }
}
