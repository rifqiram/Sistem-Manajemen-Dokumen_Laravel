<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;
use App\Models\User;

class DocumentLog extends Model
{
    use HasFactory;

    // =====================
    // TABLE
    // =====================
    protected $table = 'document_logs';

    // =====================
    // FILLABLE
    // =====================
    protected $fillable = [
        'document_id',   // nullable
        'user_id',       // nullable
        'action',        // create|update|delete|view|download|archive|restore|force_delete
        'ip_address',
    ];

    // =====================
    // RELATIONS
    // =====================

    /**
     * Relasi ke dokumen
     * Aman walau dokumen sudah dihapus
     */
    public function document()
    {
        return $this->belongsTo(Document::class)
            ->withDefault([
                'title' => 'Dokumen sudah dihapus',
            ]);
    }

    /**
     * Relasi ke user
     * Aman walau user sudah dihapus
     */
    public function user()
    {
        return $this->belongsTo(User::class)
            ->withDefault([
                'name' => 'Tidak ada pemilik',
            ]);
    }

    // =====================
    // SCOPES
    // =====================

    public function scopeAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeCreate($query)
    {
        return $query->where('action', 'create');
    }

    public function scopeUpdate($query)
    {
        return $query->where('action', 'update');
    }

    public function scopeDelete($query)
    {
        return $query->where('action', 'delete');
    }

    public function scopeArchive($query)
    {
        return $query->where('action', 'archive');
    }

    public function scopeRestore($query)
    {
        return $query->where('action', 'restore');
    }

    public function scopeDownload($query)
    {
        return $query->where('action', 'download');
    }

    public function scopeView($query)
    {
        return $query->where('action', 'view');
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForDocument($query, int $documentId)
    {
        return $query->where('document_id', $documentId);
    }

    // =====================
    // HELPERS (CORE)
    // =====================

    /**
     * Simpan log aktivitas (AMAN FK & USER)
     */
    public static function log(?int $documentId, string $action, ?int $userId = null): self
    {
        // 🔒 Pastikan document_id valid
        if ($documentId && !Document::where('id', $documentId)->exists()) {
            $documentId = null;
        }

        return self::create([
            'document_id' => $documentId,
            'user_id'     => $userId ?? Auth::id(),
            'action'      => $action,
            'ip_address'  => request()->ip() ?? '127.0.0.1',
        ]);
    }

    // =====================
    // VIEW (ANTI SPAM - FIX UTAMA)
    // =====================

    /**
     * Log VIEW hanya sekali dalam 15 menit
     * Aman untuk reload / multi tab
     */
    public static function logView(int $documentId): void
    {
        $userId = Auth::id();
        $ip     = request()->ip();

        $lastView = self::query()
            ->where('document_id', $documentId)
            ->where('action', 'view')
            ->where('user_id', $userId)
            ->where('ip_address', $ip)
            ->latest('created_at')
            ->first();

        // ⛔ hentikan jika masih dalam window 15 menit
        if ($lastView && $lastView->created_at->diffInMinutes(now()) < 15) {
            return;
        }

        self::log($documentId, 'view', $userId);
    }

    /**
     * Log DOWNLOAD (selalu dicatat)
     */
    public static function logDownload(int $documentId): void
    {
        self::log($documentId, 'download', Auth::id());
    }

    // =====================
    // QUERY HELPERS
    // =====================

    /**
     * Ambil log terakhir berdasarkan aksi
     */
    public static function lastAction(?int $documentId, string $action): ?self
    {
        return self::query()
            ->when($documentId, fn ($q) => $q->where('document_id', $documentId))
            ->where('action', $action)
            ->latest()
            ->first();
    }

    /**
     * Ambil semua log (global / per dokumen / per aksi)
     */
    public static function logsForDocument(?int $documentId = null, ?string $action = null)
    {
        return self::query()
            ->when($documentId, fn ($q) => $q->where('document_id', $documentId))
            ->when($action, fn ($q) => $q->where('action', $action))
            ->latest()
            ->get();
    }
}
