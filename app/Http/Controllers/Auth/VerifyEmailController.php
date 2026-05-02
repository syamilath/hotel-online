<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    protected function redirectToByRole($user): string
    {
        if ($user?->isAdmin()) {
            return route('admin.dashboard', absolute: false);
        }

        if ($user?->isOwner()) {
            return route('owner.dashboard', absolute: false);
        }

        return route('home', absolute: false);
    }

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectToByRole($request->user()).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()->intended($this->redirectToByRole($request->user()).'?verified=1');
    }
}
