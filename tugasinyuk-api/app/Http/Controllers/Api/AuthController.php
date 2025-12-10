<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
// 👇 INI YANG HILANG DAN WAJIB DITAMBAHKAN:
use Illuminate\Support\Facades\Auth; 

class AuthController extends Controller
{
public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            
            // KITA ENKRIPSI MANUAL DI SINI AGAR JELAS
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            
            'role' => 'user',
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Karena 'use Illuminate\Support\Facades\Auth;' sudah ada di atas,
        // baris ini sekarang AKAN BERHASIL (Tidak error lagi).
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $user = Auth::user();

        // Regenerasi Session ID (Wajib untuk SPA Cookie)
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        // ❌ KODE LAMA (Hapus Token):
        // $request->user()->currentAccessToken()->delete();

        // ✅ KODE BARU (Hapus Session Cookie):
        // Logout dari guard 'web'
        Auth::guard('web')->logout();

        // Hancurkan session dan regenerasi token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logout berhasil']);
    }
}