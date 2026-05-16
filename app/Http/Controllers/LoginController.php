<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm()
    {
        $rememberUsername = Cookie::get('remember_user', '');

        return view('login', compact('rememberUsername'));
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Handle Remember Me
            if ($request->boolean('remember')) {
                Cookie::queue('remember_user', $request->username, 60 * 24 * 7); // 7 hari
            } else {
                Cookie::queue(Cookie::forget('remember_user'));
            }

            return redirect()->intended('index');
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['login' => 'Username atau Password salah!']);
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}