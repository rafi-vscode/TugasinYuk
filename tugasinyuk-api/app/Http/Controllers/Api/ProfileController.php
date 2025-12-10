<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Update Profil (Nama, Email, Foto, Password)
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'avatar' => 'nullable|image|max:2048', // Max 2MB
            'password' => 'nullable|min:8|confirmed', // Opsional (kalau mau ganti)
        ]);

        // 1. Update Data Dasar
        $user->name = $request->name;
        $user->email = $request->email;

        // 2. Cek Ganti Password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 3. Cek Upload Foto
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika bukan default
            if ($user->avatar_url && Storage::disk('public')->exists($user->avatar_url)) {
                Storage::disk('public')->delete($user->avatar_url);
            }
            
            // Simpan foto baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_url = $path; // Pastikan kamu tambah kolom ini di DB atau pakai accessor
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $user
        ]);
    }
}