<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validate 'username', 'password', AND the new 'branch' field
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'branch'   => ['required', 'string'], // Added validation for branch
        ]);

        // 2. Attempt to login using only username and password
        // We extract only username/password for the actual Auth attempt
        $auth_data = $request->only('username', 'password');

        if (Auth::attempt($auth_data, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // 3. CAPTURE BRANCH: Save the branch name to the session
            // This allows the top bar to display it dynamically
            session(['active_branch' => $request->branch]);

            return redirect('/dashboard');
        }

        // 4. If login fails, go back with the error message
        return back()->withErrors([
            'username' => __('auth.failed'),
        ])->onlyInput('username');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}