<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
   
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

     
        $rememberUsername = Cookie::get('remember_user', '');

        return view('auth.login', compact('rememberUsername'));
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        // Auth::attempt() otomatis cek hash password
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

           
            if ($request->boolean('remember')) {
                Cookie::queue('remember_user', $request->username, 60 * 24 * 7);
            } else {
                Cookie::queue(Cookie::forget('remember_user'));
            }

            return redirect()->route('dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['login' => 'Username atau Password salah!']);
    }

   
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('remember_user'));

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}