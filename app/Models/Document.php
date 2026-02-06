<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Archive;
use App\Models\DocumentLog;

class Document extends Model
{
    use HasFactory;

    // =====================
    // FILLABLE
    // =====================
    protected $fillable = [
        'title',
        'file_path',
        'file_type',
        'file_size',
        'user_id',
        'is_archived',
    ];

    // =====================
    // CASTS
    // =====================
    protected $casts = [
        'file_size'   => 'integer',
        'is_archived' => 'boolean',
        'last_accessed_at' => 'datetime',
    ];

    // =====================
    // RELATIONS
    // =====================

    /**
     * Pemilik dokumen
     * Jika user sudah dihapus → "Tidak ada pemilik"
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Tidak ada pemilik'
        ]);
    }

    /**
     * Log aktivitas dokumen
     */
    public function logs()
    {
        return $this->hasMany(DocumentLog::class);
    }

    /**
     * Arsip dokumen (1 : 1)
     */
    public function archive()
    {
        return $this->hasOne(Archive::class, 'original_document_id');
    }

    // =====================
    // SCOPES
    // =====================
    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    // =====================
    // HELPERS
    // =====================
    public function isPdf(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }

    public function isWord(): bool
    {
        return in_array(strtolower($this->file_type), ['doc', 'docx']);
    }

    public function fileUrl(): string
    {
        return Storage::url($this->file_path);
    }

    public function formattedSize(): string
    {
        return $this->file_size
            ? round($this->file_size / 1024 / 1024, 2) . ' MB'
            : '0 MB';
    }

    public function isArchived(): bool
    {
        return (bool) $this->is_archived;
    }

    // =====================
    // MOVE TO ARCHIVE (ANTI DOBEL)
    // =====================
    /**
     * Pindahkan dokumen ke arsip
     *
     * - Tidak membuat archive dobel
     * - Dokumen tetap ada di table documents
     * - Aman walau user sudah dihapus
     */
    public function moveToArchive(?int $deletedByUserId = null): Archive
    {
        if ($this->archive) {
            if (!$this->isArchived()) {
                $this->update(['is_archived' => true]);
            }
            return $this->archive;
        }

        $deletedByUserId = User::find($deletedByUserId)
            ? $deletedByUserId
            : (Auth::check() ? Auth::id() : null);

        $originalUserId = User::find($this->user_id)
            ? $this->user_id
            : null;

        return DB::transaction(function () use ($deletedByUserId, $originalUserId) {

            $archive = Archive::create([
                'original_document_id' => $this->id,
                'title'                => $this->title,
                'file_path'            => $this->file_path,
                'file_type'            => $this->file_type,
                'file_size'            => $this->file_size,
                'original_user_id'     => $originalUserId,
                'deleted_by_user'      => $deletedByUserId,
            ]);

            $this->update([
                'is_archived' => true
            ]);

            DocumentLog::log($this->id, 'archive', $deletedByUserId);

            return $archive;
        });
    }

    // =====================
    // RESTORE FROM ARCHIVE
    // =====================
    /**
     * Restore dokumen dari arsip ke dokumen aktif
     *
     * - is_archived = false
     * - archive dihapus
     * - aman jika user sudah tidak ada
     */
    public function restoreFromArchive(?int $restoredByUserId = null): bool
    {
        if (!$this->isArchived()) {
            return false;
        }

        return DB::transaction(function () use ($restoredByUserId) {

            $restoredByUserId = User::find($restoredByUserId)
                ? $restoredByUserId
                : (Auth::check() ? Auth::id() : null);

            // Aktifkan dokumen
            $this->update([
                'is_archived' => false,
            ]);

            // Hapus arsip terkait
            if ($this->archive) {
                $this->archive->delete();
            }

            // Log restore
            DocumentLog::log($this->id, 'restore', $restoredByUserId);

            return true;
        });
    }

    // =====================
    // DELETE FILE FISIK
    // =====================
    public function deleteFile(): bool
    {
        if ($this->file_path && Storage::disk('public')->exists($this->file_path)) {
            return Storage::disk('public')->delete($this->file_path);
        }
        return false;
    }

    // =====================
    // DELETE PERMANENT
    // =====================
    /**
     * Hapus permanen:
     * - file
     * - archive
     * - document
     */
    public function deletePermanent(): bool
    {
        return DB::transaction(function () {

            if ($this->archive) {
                $this->archive->delete();
            }

            $this->deleteFile();

            // Hapus dokumen permanen dari DB
            return $this->forceDelete();
        });
    }
}
