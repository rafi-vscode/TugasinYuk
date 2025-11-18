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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pembuat tugas

        // Ini akan jadi foreign key ke tabel 'rooms'
        // Kita biarkan nullable() agar bisa dibuat tanpa error dulu
        $table->foreignId('room_id')->nullable(); 

        $table->string('title');
        $table->text('description')->nullable();
        $table->timestamp('due_date')->nullable();

        // $table->boolean('is_completed') SUDAH KITA HAPUS (ini penting)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
