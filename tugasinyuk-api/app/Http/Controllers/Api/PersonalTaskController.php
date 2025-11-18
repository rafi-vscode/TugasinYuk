<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class PersonalTaskController extends Controller
{
    /**
     * Tampilkan SEMUA tugas pribadi milik user yang sedang login.
     */
    public function index(Request $request)
    {
        // Ambil data user yang sedang login
        $user = $request->user();

        // Ambil semua tasks milik user ini
        // DAN pastikan 'room_id' nya NULL (kosong)
        $tasks = $user->tasks()
                    ->whereNull('room_id') 
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return response()->json($tasks);
    }

    /**
     * Simpan satu tugas pribadi BARU.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $task = $request->user()->tasks()->create([
            'title' => $request->title,
            'room_id' => null, // PENTING: Set 'room_id' ke null
            'is_completed' => false,
        ]);

        return response()->json($task, 201); // 201 = Created
    }

    /**
     * Update sebuah tugas (misal: ganti judul atau tandai selesai).
     */
    public function update(Request $request, Task $task)
    {
        // Keamanan: Pastikan user yang login adalah pemilik tugas ini
        if ($request->user()->id !== $task->user_id) {
            return response()->json(['message' => 'Akses ditolak'], 403); // 403 = Forbidden
        }

        $validatedData = $request->validate([
            'title' => 'sometimes|string|max:255',
            'is_completed' => 'sometimes|boolean',
        ]);

        $task->update($validatedData);

        return response()->json($task);
    }

    /**
     * Hapus sebuah tugas.
     */
    public function destroy(Request $request, Task $task)
    {
        // Keamanan: Pastikan user yang login adalah pemilik tugas ini
        if ($request->user()->id !== $task->user_id) {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Tugas berhasil dihapus'], 200); // 200 = OK
    }
}