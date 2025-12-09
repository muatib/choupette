<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_authenticated')) {
            return redirect()->route('admin.temp.index');
        }
        return view('admin.temp.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === env('ADMIN_USERNAME') && $password === env('ADMIN_PASSWORD')) {
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.temp.index');
        }

        return back()->with('error', 'Identifiants incorrects');
    }

    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('admin.login');
    }
}
