<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Task;
use Illuminate\Support\Facades\Auth; // Wajib ada untuk Auth::id()
use Illuminate\Support\Str;

class RoomController extends Controller
{
    /**
     * 1. LIHAT DAFTAR RUANG SAYA
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Ambil ruangan di mana user adalah PEMILIK atau MEMBER
        $rooms = Room::where('owner_id', $userId)
            ->orWhereHas('members', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('owner:id,name') // Load data pemilik
            ->latest()
            ->get();

        return response()->json($rooms);
    }

    /**
     * 2. BUAT RUANG BARU
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        // Generate Kode Unik 6 Karakter (Looping sampai nemu yang belum dipakai)
        do {
            $code = Str::upper(Str::random(6));
        } while (Room::where('code', $code)->exists());

        // Simpan ke Database (TANPA WORKSPACE)
        $room = Room::create([
            'owner_id' => Auth::id(),
            'name'     => $request->name,
            'code'     => $code,        // Kolom di DB namanya 'code'
            'description' => 'Ruang Kolaborasi',
        ]);

        // Opsional: Masukkan juga owner sebagai member agar logic frontend lebih mudah
        $room->members()->attach(Auth::id());

        return response()->json($room->load('owner:id,name'), 201);
    }

    /**
     * 3. GABUNG RUANG (JOIN)
     */
    public function join(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        // Cari berdasarkan 'code', BUKAN 'invite_code'
        $room = Room::where('code', $request->code)->first();

        if (!$room) {
            return response()->json(['message' => 'Kode ruang tidak ditemukan.'], 404);
        }

        // Cek apakah sudah bergabung
        if ($room->members()->where('user_id', Auth::id())->exists()) {
            return response()->json(['message' => 'Anda sudah bergabung di ruang ini.'], 409);
        }

        // Masukkan user ke dalam member (TANPA ROLE, karena tabel pivot kita polos)
        $room->members()->attach(Auth::id());

        return response()->json([
            'message' => 'Berhasil bergabung!',
            'room' => $room->load('owner:id,name')
        ]);
    }

    /**
     * 4. DETAIL RUANG (Untuk Header Halaman Ruang)
     */
    public function show(Request $request, Room $room)
    {
        // Cek Akses (Apakah Member / Owner?)
        $isMember = $room->members()->where('user_id', Auth::id())->exists();
        $isOwner = $room->owner_id == Auth::id();

        if (!$isMember && !$isOwner) {
            return response()->json(['message' => 'Anda tidak memiliki akses ke ruang ini.'], 403);
        }

        // Load members supaya avatar muncul
        $room->load('members:id,name,email'); 

        return response()->json(['data' => $room]);
    }

    /**
     * 5. DAFTAR TUGAS (KANBAN)
     */
public function tasks(Request $request, Room $room)
    {
        $userId = Auth::id();

        // Cek Akses
        if (!$room->members()->where('user_id', $userId)->exists() && $room->owner_id !== $userId) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        // AMBIL TUGAS + STATUS MILIK USER YG LOGIN
        $tasks = $room->tasks()->with(['creator:id,name'])->get()->map(function ($task) use ($userId) {
            // Cari apakah user ini sudah pernah geser tugas ini?
            // Kita cari di tabel pivot 'task_user'
            $userStatus = \Illuminate\Support\Facades\DB::table('task_user')
                            ->where('task_id', $task->id)
                            ->where('user_id', $userId)
                            ->value('status');
            
            // Jika belum ada record, defaultnya 'todo'
            $task->my_status = $userStatus ?? 'todo';
            
            return $task;
        });

        return response()->json(['data' => $tasks]);
    }

    /**
     * 6. BUAT TUGAS BARU (HANYA ADMIN)
     */
public function storeTask(Request $request, Room $room)
{
    if ($room->owner_id !== Auth::id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $request->validate([
        'title' => 'required',
        'material' => 'nullable|file|max:20480', // Max 20MB
    ]);

    // Proses Upload
    $materialPath = null;
    $materialType = null;

    if ($request->hasFile('material')) {
        $file = $request->file('material');
        $materialPath = $file->store('materials', 'public');
        $materialType = $file->getClientOriginalExtension();
    }

    // Simpan ke DB
    $task = $room->tasks()->create([
        'creator_id'    => Auth::id(),
        'title'         => $request->title,
        
        // Pastikan field ini masuk ke create:
        'description'   => $request->description,
        'deadline'      => $request->deadline,
        'material_url'  => $materialPath,
        'material_type' => $materialType,
    ]);

    return response()->json(['data' => $task], 201);
}
}