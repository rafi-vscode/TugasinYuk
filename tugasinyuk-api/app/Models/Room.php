<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    // 1. Definisikan nama tabel agar aman
    protected $table = 'rooms';

    // 2. Sesuaikan fillable dengan Migrasi TERBARU kita
    protected $fillable = [
        'name',
        'code',         // Dulu 'invite_code', sekarang 'code'
        'description',  // Tambahan baru
        'owner_id',
        // 'workspace_id' SUDAH DIHAPUS, jangan dimasukkan lagi
    ];

    /**
     * Relasi ke Pemilik Ruang (Owner)
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Relasi ke Tugas (Tasks)
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Relasi ke Anggota (Members)
     * Pivot table: 'room_user'
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'room_user', 'room_id', 'user_id')
                    ->withTimestamps();
        // Note: Saya menghapus ->withPivot('role') karena di migrasi tadi kita belum buat kolom role.
    }

    // FUNGSI workspace() SUDAH TIDAK ADA (HAPUS SAJA)
}