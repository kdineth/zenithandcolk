<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Lock this controller to authenticated admins only.
     * (Make sure 'admin' middleware is registered in app/Http/Kernel.php)
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * GET /admin  (named: admin.dashboard)
     */
    public function dashboard()
    {
        // View: resources/views/admin/dashboard.blade.php
        return view('admin.dashboard');
    }
}
