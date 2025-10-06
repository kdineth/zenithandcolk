<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        // If we have an API token in the web session, revoke it on the API
        if ($token = $request->session()->get('api_token')) {
            // POST /api/logout with Bearer token (your API already supports this)
            try {
                Http::withToken($token)->post(url('/api/logout'));
            } catch (\Throwable $e) {
                // Ignore network/API errors—still clear the local session
            }
        }

        // Clear web session
        $request->session()->forget(['api_token','user_role','user_name','user_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Back to home (or login) with a friendly flash message
        return redirect()->route('home')->with('message', 'Logged out');
    }
}
