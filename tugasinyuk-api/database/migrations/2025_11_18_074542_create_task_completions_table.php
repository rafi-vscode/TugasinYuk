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
    // Ini adalah tabel "jembatan" antara 'tasks' dan 'users'
    Schema::create('task_completions', function (Blueprint $table) {
        $table->id();

        // Sambungkan ke tabel 'tasks'
        $table->foreignId('task_id')->constrained()->onDelete('cascade');

        // Sambungkan ke tabel 'users'
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->timestamps();

        // Kunci unik: Satu user hanya bisa menyelesaikan
        // satu tugas sebanyak satu kali.
        $table->unique(['task_id', 'user_id']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_completions');
    }
};
