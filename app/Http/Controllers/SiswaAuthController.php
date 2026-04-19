<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaAuthController extends Controller
{
    public function login()
    {
        return view('auth.siswa-login');
    }

    public function loginProcess(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('siswa')->attempt([
            'nisn' => $request->nisn,
            'password' => $request->password
        ])) {
            $request->session()->regenerate();
            return redirect('/dashboard-us');
        }

        return back()->with('error', 'NISN atau password salah!');
    }
}

