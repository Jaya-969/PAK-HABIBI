<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
USE illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function show()
    {
        return view('Auth.Login');
    }



    public function login(Request $request)
    {
        $credential = $request->validate([
            'email' => ['required', 'email'],
            'password'=> ['required'],
        ], [
            'email.required' => 'EMAIL INI WAJIB DIISI.',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Passrword wajib diisi.',
        ]);

        if (Auth::attempt($credential, $request ->remember)) {
            $request->session()-> regenerate();

            return redirect()->intended('/dashboard')
            ->with('success', 'Login berhasil.');
        }
        
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logout berhasil.');
    }
}