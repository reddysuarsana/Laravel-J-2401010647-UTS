<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Simulasi login (sementara tanpa database)
        if ($credentials['email'] === 'admin@gmail.com' && $credentials['password'] === 'admin123') {
            session(['user' => 'admin']);
            return redirect('/')->with('success', 'Berhasil login!');
        }

        return back()->withErrors([
            'loginError' => 'Email atau password salah.',
        ]);
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}