<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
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
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->redirectToByRole($request->user()));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
