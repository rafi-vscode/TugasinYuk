<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TaskComment;
use App\Models\TaskSubmission;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    // Update Status Individu (Todo -> In Progress -> Done)
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:todo,in_progress,done'
        ]);

        $userId = Auth::id();

        // Gunakan updateOrInsert agar:
        // 1. Jika belum ada record, dibuat baru.
        // 2. Jika sudah ada, diupdate statusnya.
        DB::table('task_user')->updateOrInsert(
            ['task_id' => $task->id, 'user_id' => $userId],
            ['status' => $request->status, 'updated_at' => now()]
        );

        return response()->json(['message' => 'Status diperbarui']);
    }

public function showDetails(Request $request, Task $task)
    {
        // Load data penting
        $task->load(['creator:id,name', 'comments.user:id,name']);
        
        $mySubmission = TaskSubmission::where('task_id', $task->id)
                        ->where('user_id', Auth::id())
                        ->first();

        return response()->json([
            'task' => $task,
            'my_submission' => $mySubmission
        ]);
    }

// B. API Kirim Chat
public function storeComment(Request $request, Task $task)
{
    $request->validate(['message' => 'required|string']);

    $comment = TaskComment::create([
        'task_id' => $task->id,
        'user_id' => Auth::id(),
        'message' => $request->message
    ]);

    return response()->json($comment->load('user:id,name'));
}

// C. API Kumpulkan Tugas (Upload File / Link)
public function submitWork(Request $request, Task $task)
{
    $request->validate([
        'file' => 'nullable|file|max:10240', // Max 10MB
        'link_url' => 'nullable|url',
        'notes' => 'nullable|string'
    ]);

    $path = null;
    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('submissions', 'public');
    }

    $submission = TaskSubmission::updateOrCreate(
        ['task_id' => $task->id, 'user_id' => Auth::id()],
        [
            'file_url' => $path,
            'link_url' => $request->link_url,
            'notes' => $request->notes,
        ]
    );

    // Otomatis ubah status personal jadi "DONE" saat mengumpulkan
    // (Panggil logika update status yg kemarin kita buat)
    \Illuminate\Support\Facades\DB::table('task_user')->updateOrInsert(
        ['task_id' => $task->id, 'user_id' => Auth::id()],
        ['status' => 'done', 'updated_at' => now()]
    );

    return response()->json(['message' => 'Tugas berhasil dikumpulkan!', 'data' => $submission]);
}

public function destroy(Task $task)
    {
        // 1. Ambil Data
        $userLogin = Auth::user(); // User yang sedang klik tombol hapus
        $idLogin = (int) $userLogin->id; // ID User
        $roomOwnerId = (int) $task->room->owner_id; // ID Pemilik Ruangan

        // 2. CEK LOG DI TERMINAL (Opsional, biar kelihatan di cmd)
        // \Illuminate\Support\Facades\Log::info("Coba Hapus: User {$idLogin} vs Owner {$roomOwnerId}");

        // 3. LOGIKA PENGECEKAN
        // Jika ID Login BEDA dengan Owner, DAN dia bukan admin sistem
        if ($idLogin !== $roomOwnerId && $userLogin->role !== 'admin') {
            
            // 👇 KITA BALIKAN DATA JSON BIAR MUNCUL DI ERROR PREVIEW BROWSER
            return response()->json([
                'message' => 'DEBUG MODE: Gagal Hapus',
                'info_penting' => [
                    'kamu_siapa_nama' => $userLogin->name,
                    'kamu_siapa_id'   => $idLogin,
                    'pemilik_ruang_id'=> $roomOwnerId,
                    'apakah_sama'     => ($idLogin === $roomOwnerId) ? 'YA' : 'TIDAK',
                ]
            ], 403);
        }

        // Hapus file
        if ($task->material_url) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($task->material_url);
        }

        // Hapus data
        $task->delete();

        return response()->json(['message' => 'Tugas berhasil dihapus']);
    }

public function cancelSubmission(Request $request, Task $task)
    {
        $userId = Auth::id();

        // 1. Cari data pengumpulan
        $submission = TaskSubmission::where('task_id', $task->id)
                        ->where('user_id', $userId)
                        ->first();

        if (!$submission) {
            return response()->json(['message' => 'Belum ada tugas yang dikumpulkan.'], 404);
        }

        // 2. Hapus File Fisik (Jika ada)
        if ($submission->file_url) {
            Storage::disk('public')->delete($submission->file_url);
        }

        // 3. Hapus Record Database
        $submission->delete();

        // 4. Kembalikan Status User jadi 'in_progress'
        \Illuminate\Support\Facades\DB::table('task_user')->updateOrInsert(
            ['task_id' => $task->id, 'user_id' => $userId],
            ['status' => 'in_progress', 'updated_at' => now()]
        );

        return response()->json(['message' => 'Pengumpulan dibatalkan.']);
    }
}