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
    // Ini adalah tabel "jembatan" antara 'rooms' dan 'users'
    Schema::create('room_user', function (Blueprint $table) {
        $table->id();

        // Sambungkan ke tabel 'rooms'
        $table->foreignId('room_id')->constrained()->onDelete('cascade');

        // Sambungkan ke tabel 'users'
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // Sesuai konsep Anda, kita tambahkan 'role' di dalam kelas
        $table->string('role')->default('member'); // Misal: 'owner', 'admin', 'member'

        $table->timestamps();

        // Kunci unik: Pastikan satu user tidak bisa join
        // ke kelas yang sama lebih dari satu kali.
        $table->unique(['room_id', 'user_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_user');
    }
};
