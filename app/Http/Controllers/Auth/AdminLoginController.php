<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     * GET  /admin/login   (route: admin.login)
     */
    public function create()
    {
        // If already logged in and an admin, go straight to dashboard
        if (Auth::check() && $this->isAdmin(Auth::user())) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    /**
     * Handle admin login submit.
     * POST /admin/login   (route: admin.login.submit)
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($this->isAdmin($user)) {
                // Honor intended URL under /admin if any, else admin dashboard
                return redirect()->intended(route('admin.dashboard'));
            }

            // Logged in but not an admin → immediately log out and show error
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Unauthorized: admin account required.'])
                ->onlyInput('email');
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials.'])
            ->onlyInput('email');
    }

    /**
     * Admin logout.
     * POST /admin/logout  (route: admin.logout)
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Small helper to detect admin role across implementations.
     */
    private function isAdmin($user): bool
    {
        // Prefer a model helper if you added one
        if (method_exists($user, 'isAdmin')) {
            return $user->isAdmin();
        }

        // Fallbacks: string role or role_id mapping
        return (($user->role ?? null) === 'admin') || (($user->role_id ?? null) === 1);
    }
}
