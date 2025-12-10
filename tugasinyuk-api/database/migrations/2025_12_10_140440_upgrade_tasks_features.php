<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    // 1. Update tabel tasks (Tambah kolom materi, deadline, dll)
    Schema::table('tasks', function (Blueprint $table) {
        $table->text('description')->nullable()->change(); // Pastikan bisa text panjang
        $table->dateTime('deadline')->nullable();
        $table->string('material_url')->nullable(); // Untuk upload PDF/Video materi
        $table->string('material_type')->nullable(); // 'video', 'pdf', 'image', etc
    });

    // 2. Tabel Pengumpulan Tugas (Submissions)
    Schema::create('task_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->text('notes')->nullable(); // Catatan murid saat ngumpul
        $table->string('file_url')->nullable(); // File tugas
        $table->string('link_url')->nullable(); // Link tugas (misal Google Drive/Github)
        $table->timestamps();
    });

    // 3. Tabel Chatting di Tugas (Comments)
    Schema::create('task_comments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->text('message');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
