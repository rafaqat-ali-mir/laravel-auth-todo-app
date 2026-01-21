<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Example: retrieve custom session data
        $role = $request->session()->get('user_role', 'guest');

        return view('dashboard', compact('role'));
    }
}
