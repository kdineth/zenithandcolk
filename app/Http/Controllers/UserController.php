<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Lock this controller to authenticated users.
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * GET /dashboard  (named: dashboard)
     * - If the logged-in user is an admin, send them to /admin.
     * - Otherwise load the standard user dashboard view.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // If you added the isAdmin() helper on User, use it:
        if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Fallback check if you store role as a string/column
        if (($user->role ?? null) === 'admin' || ($user->role_id ?? null) === 1) {
            return redirect()->route('admin.dashboard');
        }

        // View: resources/views/dashboard.blade.php (Jetstream default)
        return view('dashboard');
    }
}
