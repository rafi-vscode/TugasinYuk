<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workspace extends Model
{
    use HasFactory;

    // Kita tambahkan $fillable
    protected $fillable = [
        'user_id',
        'name',
    ];

    /**
     * Sebuah Workspace PASTI dimiliki oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Sebuah Workspace bisa memiliki BANYAK Kelas (Room).
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}