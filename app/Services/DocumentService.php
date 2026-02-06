<?php

namespace App\Services;

use App\Models\Archive;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentService
{
    // =============================
    // LIST DOKUMEN AKTIF
    // =============================
    public function getActiveDocuments()
    {
        return Document::with(['user', 'logs'])
            ->where('is_archived', false)
            ->latest()
            ->get();
    }

    // =============================
    // LIST ARSIP DOKUMEN
    // =============================
    public function getArchivedDocuments()
    {
        return Archive::with(['originalUser', 'deleterUser'])
            ->latest()
            ->get();
    }

    // =============================
    // HISTORY DOKUMEN
    // =============================
    public function getDocumentHistory()
    {
        return DocumentLog::with(['document', 'user'])
            ->latest()
            ->paginate(20);
    }

    // =============================
    // HAPUS HISTORY TERPILIH
    // =============================
    public function deleteSelectedHistory(array $logIds): void
    {
        DocumentLog::whereIn('id', $logIds)->delete();
    }

    // =============================
    // SIMPAN DOKUMEN BARU
    // =============================
    public function storeDocument(array $data, int $userId): Document
    {
        $file = $data['file'];

        $document = Document::create([
            'title'       => $data['title'],
            'file_path'   => $file->store('documents', 'public'),
            'file_type'   => strtolower($file->getClientOriginalExtension()),
            'file_size'   => $file->getSize(),
            'user_id'     => $userId,
            'is_archived' => false,
        ]);

        DocumentLog::log($document->id, 'create', $userId);

        return $document;
    }

    // =============================
    // UPDATE DOKUMEN
    // =============================
    public function updateDocument(array $data, Document $document): Document
    {
        if (!empty($data['file'])) {
            Storage::disk('public')->delete($document->file_path);

            $file = $data['file'];
            $document->file_path = $file->store('documents', 'public');
            $document->file_type = strtolower($file->getClientOriginalExtension());
            $document->file_size = $file->getSize();
        }

        $document->title = $data['title'];
        $document->save();

        DocumentLog::log($document->id, 'update', Auth::id());

        return $document;
    }

    // =============================
    // ARSIPKAN DOKUMEN
    // =============================
    public function archiveDocument(Document $document, int $userId): void
    {
        if ($document->is_archived) {
            throw new \Exception('Dokumen sudah diarsipkan');
        }

        DB::transaction(function () use ($document, $userId) {
            Archive::archiveDocument($document, $userId);
            $document->update(['is_archived' => true]);
            DocumentLog::log($document->id, 'archive', $userId);
        });
    }

    // =============================
    // RESTORE ARSIP
    // =============================
    public function restoreArchive(Archive $archive): void
    {
        DB::transaction(function () use ($archive) {
            $document = Document::find($archive->original_document_id);

            if (!$document) {
                throw new \Exception('Dokumen asli tidak ditemukan');
            }

            $document->update(['is_archived' => false]);
            DocumentLog::log($document->id, 'restore', Auth::id());

            $archive->delete();
        });
    }

    // =============================
    // HAPUS PERMANEN ARSIP
    // =============================
    public function destroyArchive(Archive $archive): void
    {
        DB::transaction(function () use ($archive) {
            $archive->deleteFile();
            DocumentLog::log($archive->original_document_id, 'force_delete', Auth::id());
            $archive->delete();
        });
    }

    // =============================
    // VIEW DOKUMEN (BLANK PAGE)
    // LOG VIEW OTOMATIS & ANTI DOBEL
    // =============================
    public function view(Document $document, int $userId)
    {
        $filePath = Storage::disk('public')->path($document->file_path);
        abort_unless(file_exists($filePath), 404);

        // 🔒 log view sekali (anti spam)
        DocumentLog::logView($document->id);

        return response()->file($filePath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline',
        ]);
    }

    // =============================
    // DOWNLOAD (LOG DOWNLOAD)
    // =============================
    public function download(Document $document, int $userId)
    {
        $filePath = Storage::disk('public')->path($document->file_path);
        abort_unless(file_exists($filePath), 404);

        DocumentLog::logDownload($document->id);

        return response()->download(
            $filePath,
            $document->title . '.' . $document->file_type
        );
    }
}
