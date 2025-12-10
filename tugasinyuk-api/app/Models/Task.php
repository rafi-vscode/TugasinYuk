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
     * Kolom yang boleh diisi.
     * Perhatikan: 'is_completed' SUDAH DIHAPUS karena status sekarang milik masing-masing user.
     */
    protected $fillable = [
        'room_id',
        'creator_id', // Kita ubah user_id jadi creator_id biar jelas (Pembuat Soal)
        'title',

        'description',
        'deadline',
        'material_url',  // Path file materi
        'material_type', // Jenis file (pdf/video)
    ];

    /**
     * Tugas ini milik Ruang mana?
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Siapa PEMBUAT tugas ini? (Biasanya Admin/Ketua Kelas)
     */
    public function creator(): BelongsTo
    {
        // Kita arahkan ke kolom 'creator_id' di tabel tasks
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Siapa saja yang MENGERJAKAN tugas ini?
     * Relasi Many-to-Many ke User lewat tabel pivot 'task_user'.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_user')
                    ->withPivot('status') // <--- INI KUNCINYA (Ambil status todo/done)
                    ->withTimestamps();
    }

public function comments()
    {
        return $this->hasMany(TaskComment::class)->latest(); // Urutkan dari yang terbaru
    }

    /**
     * Relasi ke Pengumpulan Tugas
     */
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }
}
