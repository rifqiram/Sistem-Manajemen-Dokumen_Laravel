<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use App\Models\User;
use Exception;

class Archive extends Model
{
    use HasFactory;

    // =====================
    // FILLABLE
    // =====================
    protected $fillable = [
        'original_document_id', // ID dokumen asli (nullable)
        'title',                // Judul dokumen
        'file_path',            // Path file di storage
        'file_type',            // Tipe file (pdf, doc, docx, dll)
        'file_size',            // Ukuran file dalam bytes
        'original_user_id',     // Pemilik dokumen asli (nullable)
        'deleted_by_user',      // User yang menghapus / mengarsipkan (nullable)
    ];

    // =====================
    // CASTS
    // =====================
    protected $casts = [
        'file_size' => 'integer',
    ];

    // =====================
    // RELATIONS
    // =====================

    /**
     * Dokumen asli sebelum diarsipkan
     */
    public function originalDocument()
    {
        return $this->belongsTo(Document::class, 'original_document_id')
                    ->withDefault(['title' => 'Dokumen Dihapus']);
    }

    /**
     * Pemilik dokumen asli (nullable)
     */
    public function originalUser()
    {
        return $this->belongsTo(User::class, 'original_user_id')
                    ->withDefault(['name' => 'Tidak Ada Pemilik']);
    }

    /**
     * User yang menghapus / mengarsipkan dokumen (nullable)
     */
    public function deleterUser()
    {
        return $this->belongsTo(User::class, 'deleted_by_user')
                    ->withDefault(['name' => 'System']);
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

    public function deleteFile(): bool
    {
        if (Storage::disk('public')->exists($this->file_path)) {
            return Storage::disk('public')->delete($this->file_path);
        }
        return false;
    }

    // =====================
    // RESTORE DOCUMENT
    // =====================

    /**
     * Pulihkan arsip menjadi dokumen aktif
     */
    public function restoreDocument(): Document
    {
        // Cegah dokumen dobel (path sama)
        $exists = Document::where('file_path', $this->file_path)->exists();

        if ($exists) {
            throw new Exception('Dokumen sudah ada di daftar aktif.');
        }

        // Buat dokumen baru
        $document = Document::create([
            'title'     => $this->title,
            'file_path'=> $this->file_path,
            'file_type'=> $this->file_type,
            'file_size'=> $this->file_size,
            'user_id'  => $this->original_user_id, // boleh NULL
        ]);

        // Hapus arsip (tanpa hapus file)
        $this->delete();

        return $document;
    }

    // =====================
    // SCOPES
    // =====================

    public function scopePdf($query)
    {
        return $query->where('file_type', 'pdf');
    }

    public function scopeWord($query)
    {
        return $query->whereIn('file_type', ['doc', 'docx']);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('original_user_id', $userId);
    }

    public function scopeDeletedBy($query, $userId)
    {
        return $query->where('deleted_by_user', $userId);
    }

    // =====================
    // STATIC HELPERS
    // =====================

    public static function archiveDocument(Document $document, ?int $deletedByUserId = null)
    {
        return self::create([
            'original_document_id' => $document->id,
            'title'               => $document->title,
            'file_path'           => $document->file_path,
            'file_type'           => $document->file_type,
            'file_size'           => $document->file_size,
            'original_user_id'    => $document->user_id,
            'deleted_by_user'     => $deletedByUserId,
        ]);
    }

    // =====================
    // DELETE PERMANENT
    // =====================

    /**
     * Hapus arsip beserta file fisik
     */
    public function deletePermanent(): bool
    {
        $this->deleteFile();
        return $this->delete();
    }
}
