<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLoginController extends Controller
{
    /**
     * Show the user login form.
     * GET /login  (route: user.login)
     */
    public function create()
    {
        // If already logged in, send them to the right place
        if (Auth::check()) {
            return $this->isAdmin(Auth::user())
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.user-login');
    }

    /**
     * Handle user login submit.
     * POST /login  (route: user.login.submit)
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // If it's an admin who logged in from the user form, route to /admin
            if ($this->isAdmin($user)) {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Normal user → go to /dashboard (or intended)
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials.'])
            ->onlyInput('email');
    }

    /**
     * User logout.
     * POST /logout  (route: user.logout)
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Back to public home (or login if you prefer)
        return redirect()->route('home');
    }

    /**
     * Helper: detect admin role across implementations.
     */
    private function isAdmin($user): bool
    {
        if (method_exists($user, 'isAdmin')) {
            return $user->isAdmin();
        }
        return (($user->role ?? null) === 'admin') || (($user->role_id ?? null) === 1);
    }
}
