<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Workspace;
use Illuminate\Support\Str;

class RoomController extends Controller
{
    // 1. LIHAT DAFTAR RUANG SAYA
public function index(Request $request)
{
    $rooms = $request->user()->rooms()
        ->withPivot('role')
        ->with('owner:id,name') // tampilkan nama owner
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($rooms);
}

public function store(Request $request)
{
    $request->validate(['name' => 'required|string|max:255']);

    $workspace = $request->user()->workspaces()->firstOrCreate([
        'name' => 'Ruang Belajar Saya'
    ]);

    do {
        $code = Str::upper(Str::random(6));
    } while (Room::where('invite_code', $code)->exists());

    $room = Room::create([
        'workspace_id' => $workspace->id,
        'owner_id' => $request->user()->id,
        'name'       => $request->name,
        'invite_code' => $code,
    ]);

    $room->members()->attach($request->user()->id, ['role' => 'owner']);

    return response()->json($room->load('owner:id,name'), 201);
}

public function join(Request $request)
{
    $request->validate(['code' => 'required|string']);

    $room = Room::where('invite_code', $request->code)->first();

    if (!$room) return response()->json(['message' => 'Kode tidak ditemukan.'], 404);

    if ($room->members()->where('user_id', $request->user()->id)->exists()) {
        return response()->json(['message' => 'Sudah bergabung.'], 409);
    }

    $room->members()->attach($request->user()->id, ['role' => 'member']);

    return response()->json([
        'message' => 'Berhasil bergabung!',
        'room' => $room->load('owner:id,name')->load(['members:id,name'])
    ]);
}

}