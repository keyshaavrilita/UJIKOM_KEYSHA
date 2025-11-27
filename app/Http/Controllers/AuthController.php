<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     // halaman login
    public function login()
    {
        return view('auth.login');
    }

    // proses login
    public function loginProses(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah!'
        ]);
    }

    // logout
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }


}
