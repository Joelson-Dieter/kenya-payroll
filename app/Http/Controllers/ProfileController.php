<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        /*
         * Retrieve only validated profile fields.
         */
        $validated = $request->validated();

        /*
         * Determine whether the email address has changed.
         */
        $emailChanged = $user->email !== $validated['email'];

        /*
         * Update the user's profile information.
         */
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        /*
         * Reset email verification only when the email changes.
         * Preserve the existing verification status otherwise.
         */
        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-information-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        /*
         * Require the current password before allowing account deletion.
         */
        $request->validateWithBag('userDeletion', [
            'password' => [
                'required',
                'current_password',
            ],
        ]);

        $user = $request->user();

        /*
         * Log the user out before deleting the account.
         */
        Auth::logout();

        /*
         * Delete the authenticated user's account.
         */
        $user->delete();

        /*
         * Invalidate the current session and regenerate its CSRF token.
         */
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        /*
         * Return to the application landing page.
         */
        return Redirect::to('/');
    }
}
