<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <-- Pastikan ini ada untuk fitur Admin/User
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    // --- RELASI YANG BENAR (SESUAI DB BARU) ---

    /**
     * Tugas yang DIBUAT oleh user ini.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Ruang yang DIIKUTI oleh user ini (sebagai Member).
     * Pivot table: room_user
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'room_user', 'user_id', 'room_id')
                    ->withTimestamps();
        // HAPUS ->withPivot('role'), karena tabel pivot kita sekarang polos.
    }

    /**
     * Ruang yang DIMILIKI oleh user ini (sebagai Owner).
     */
    public function ownedRooms(): HasMany
    {
        return $this->hasMany(Room::class, 'owner_id');
    }

    // HAPUS function workspaces() -> Tabelnya sudah tidak ada.
    // HAPUS function completedTasks() -> Tabel task_completions sudah tidak ada.
}