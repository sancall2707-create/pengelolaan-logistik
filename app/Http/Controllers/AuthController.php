<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'IdPengguna' => 'required|string',
            'Password' => 'required|string',
        ], [
            'IdPengguna.required' => 'ID Pengguna wajib diisi.',
            'Password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'IdPengguna' => $request->IdPengguna,
            'password' => $request->Password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'IdPengguna' => 'ID Pengguna atau Password salah.',
        ])->withInput($request->only('IdPengguna'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
