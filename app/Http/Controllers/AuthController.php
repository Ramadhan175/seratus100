<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Siswa;

class AuthController extends Controller
{
    // Admin Login Form
    public function adminLoginForm()
    {
        return view('auth.admin-login');
    }

    // Siswa Login Form
    public function siswaLoginForm()
    {
        return view('auth.siswa-login');
    }

    // Handle Admin Login
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Coba login ke guard admin
        if (Auth::guard('admin')->attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau password salah');
    }

    // Handle Siswa Login
    public function siswaLogin(Request $request)
    {
        $credentials = $request->validate([
            'nisn' => 'required',
            'password' => 'required',
        ]);

        // Coba login ke guard siswa
        if (Auth::guard('siswa')->attempt(['nisn' => $credentials['nisn'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect('/dashboard-us');
        }

        return back()->with('error', 'NISN atau password salah');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
