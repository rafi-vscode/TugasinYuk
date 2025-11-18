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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        // Setiap room/kelas masuk ke dalam satu workspace
        $table->foreignId('workspace_id')->constrained()->onDelete('cascade');
        // Setiap room punya satu pemilik (Owner)
        $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
        $table->string('name'); // Misal: "Pemrograman Web Lanjut"
        $table->string('invite_code')->unique()->nullable(); // Kode unik untuk join
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
