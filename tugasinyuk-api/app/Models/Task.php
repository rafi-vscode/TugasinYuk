<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use HasFactory;

    /**
     * Kolom-kolom yang boleh diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'title',
        'description',
        'due_date',
        'is_completed',
    ];

    /**
     * Sebuah tugas PASTI dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Sebuah Tugas bisa diselesaikan oleh BANYAK User.
     */
    public function completers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_completions')
                    ->withTimestamps();
    }
}