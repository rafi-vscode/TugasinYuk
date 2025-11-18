<?php

namespace App\Models;

// 1. TAMBAHKAN BARIS INI
use Laravel\Sanctum\HasApiTokens; 

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */

    // 2. TAMBAHKAN 'HasApiTokens' DI SINI
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function workspaces(): HasMany
    {
        return $this->hasMany(Workspace::class);
    }

    /**
     * Seorang User bisa memiliki BANYAK Tugas (Tasks).
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Seorang User bisa bergabung di BANYAK Kelas (Room),
     * dan satu Kelas bisa memiliki BANYAK User.
     * Ini adalah relasi Many-to-Many melalui tabel 'room_user'.
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class)
                    ->withPivot('role') // Kita juga ingin mengambil data 'role'
                    ->withTimestamps();
    }

    /**
     * Seorang User bisa menyelesaikan BANYAK Tugas.
     * Ini adalah relasi Many-to-Many melalui tabel 'task_completions'.
     */
    public function completedTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_completions')
                    ->withTimestamps();
    }
}