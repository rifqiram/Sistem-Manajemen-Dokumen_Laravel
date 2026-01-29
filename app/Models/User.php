<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Document;
use App\Models\Archive;
use App\Models\DocumentLog;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // =====================
    // FILLABLE
    // =====================
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',          // admin / staff / user
        'profile_photo', // optional: simpan path foto
    ];

    // =====================
    // HIDDEN
    // =====================
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // =====================
    // CASTS
    // =====================
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // =====================
    // RELATIONSHIPS
    // =====================
    /**
     * Relasi User -> Document (1 User bisa punya banyak dokumen)
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Relasi User -> Arsip yang dihapus oleh user ini
     */
    public function deletedArchives()
    {
        return $this->hasMany(Archive::class, 'deleted_by_user');
    }

    /**
     * Arsip asli dari dokumen milik user
     */
    public function originalArchives()
    {
        return $this->hasMany(Archive::class, 'original_user_id');
    }

    // =====================
    // STORAGE HELPERS
    // =====================
    /**
     * Total ukuran semua dokumen user (bytes)
     */
    public function totalFileSize(): int
    {
        return (int) $this->documents()->sum('file_size');
    }

    /**
     * Maksimal kapasitas storage per user (bytes)
     */
    public function maxStorage(): int
    {
        return match ($this->role) {
            'admin' => 50 * 1024 * 1024, // 50 MB
            'staff' => 20 * 1024 * 1024, // 20 MB
            default => 10 * 1024 * 1024, // 10 MB untuk user biasa
        };
    }

    /**
     * Cek apakah user masih bisa upload file dengan ukuran tertentu
     */
    public function canUpload(int $fileSize): bool
    {
        return ($this->totalFileSize() + $fileSize) <= $this->maxStorage();
    }

    // =====================
    // ROLE CHECK HELPERS
    // =====================            
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // =====================
    // MODEL EVENTS
    // =====================
    protected static function booted()
    {
        static::deleting(function ($user) {
            // ❌ Jangan hapus admin
            if ($user->isAdmin()) {
                throw new \Exception("Admin tidak bisa dihapus.");
            }

            DB::transaction(function () use ($user) {

                // Arsipkan semua dokumen staff sebelum dihapus
                foreach ($user->documents as $document) {
                    // Pastikan user penghapus valid, fallback ke 1 jika null
                    $deletedByUserId = $user->id ?? 1;

                    // Pindahkan dokumen ke arsip
                    $document->moveToArchive($deletedByUserId);

                    // Catat log
                    DocumentLog::log($document->id, 'archive');

                    // Hapus dokumen dari tabel documents (file tetap di storage)
                    $document->delete();
                }
            });
        });
    }
}
