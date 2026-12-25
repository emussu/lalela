<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Show forgot password page
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send reset link
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        // ✅ SUCCESS
        if ($status == Password::RESET_LINK_SENT) {
            return back()->with('success',
                '📩 Password reset link sent successfully! Please check your email inbox.'
            );
        }

        // ❌ FAILURE
        return back()
            ->withInput($request->only('email'))
            ->with('error',
                '❌ We could not find an account with that email address.'
            );
    }
}