<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // ================= LOGIN VIEW =================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ================= LOGIN PROCESS =================
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            // 🔥 cek aktivasi user
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->with('error', 'Akun belum diaktifkan oleh admin');
            }

            // 🔥 redirect berdasarkan role
            if (Auth::user()->role == 'admin') {
                return redirect()->route('dashboard');
            } elseif (Auth::user()->role == 'petugas') {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('dashboard');
            }
        }

        return back()->with('error', 'Email atau password salah');
    }

    // ================= REGISTER VIEW =================
    public function showRegister()
    {
        return view('auth.register');
    }

    // ================= REGISTER PROCESS =================
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'peminjam',
            'is_active' => false // 🔥 harus diaktifkan admin
        ]);

        return redirect('/')->with('success', 'Registrasi berhasil, tunggu aktivasi admin');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}