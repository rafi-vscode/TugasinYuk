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

    // Kita tambahkan $fillable
    protected $fillable = [
        'workspace_id',
        'owner_id',
        'name',
        'invite_code',
    ];

    /**
     * Sebuah Kelas (Room) PASTI ada di dalam satu Workspace.
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /**
     * Sebuah Kelas (Room) PASTI dimiliki oleh satu User (Owner).
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Sebuah Kelas (Room) bisa memiliki BANYAK Tugas (Tasks).
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Sebuah Kelas (Room) bisa memiliki BANYAK Anggota (User).
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }
}