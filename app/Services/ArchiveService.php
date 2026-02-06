<?php

namespace App\Services;

use App\Models\Archive;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ArchiveService
{
    /**
     * Ambil semua arsip
     */
    public function getAllArchives()
    {
        return Archive::with(['originalUser', 'deleterUser'])
            ->latest()
            ->get();
    }

    /**
     * Ambil history log arsip
     */
    public function getArchiveHistory()
    {
        $documentIds = Archive::pluck('original_document_id')->filter();

        return DocumentLog::with(['document', 'user'])
            ->whereIn('document_id', $documentIds)
            ->latest()
            ->paginate(20);
    }

    /**
     * Hapus history log arsip terpilih
     */
    public function deleteSelectedHistory(array $logIds)
    {
        DocumentLog::whereIn('id', $logIds)->delete();
    }

    /**
     * Hapus arsip permanen
     */
    public function destroyArchive(Archive $archive, int $userId)
    {
        DB::transaction(function () use ($archive, $userId) {
            $archive->deleteFile();

            DocumentLog::log(
                $archive->original_document_id,
                'delete_archive',
                $userId
            );

            $archive->delete();
        });
    }

    /**
     * Restore arsip ke dokumen aktif
     */
    public function restoreArchive(Archive $archive, int $userId)
    {
        DB::transaction(function () use ($archive, $userId) {
            $document = Document::find($archive->original_document_id);
            $userIdValid = $archive->original_user_id ?? $userId;

            if ($document) {
                $document->update([
                    'title'       => $archive->title,
                    'file_path'   => $archive->file_path,
                    'file_type'   => $archive->file_type,
                    'file_size'   => $archive->file_size,
                    'user_id'     => $userIdValid,
                    'is_archived' => false,
                ]);
            } else {
                Document::create([
                    'title'       => $archive->title,
                    'file_path'   => $archive->file_path,
                    'file_type'   => $archive->file_type,
                    'file_size'   => $archive->file_size,
                    'user_id'     => $userIdValid,
                    'is_archived' => false,
                ]);
            }

            DocumentLog::log(
                $archive->original_document_id,
                'restore_document',
                $userId
            );

            $archive->delete();
        });
    }

    /**
     * Preview arsip
     */
    public function preview(Archive $archive)
    {
        $filePath = storage_path('app/public/' . $archive->file_path);
        abort_unless(file_exists($filePath), 404);

        DocumentLog::log(
            $archive->original_document_id,
            'view_archive'
        );

        return response()->file($filePath);
    }

    /**
     * Download arsip
     */
    public function download(Archive $archive)
    {
        $filePath = storage_path('app/public/' . $archive->file_path);
        abort_unless(file_exists($filePath), 404);

        DocumentLog::log(
            $archive->original_document_id,
            'download_archive'
        );

        return response()->download(
            $filePath,
            $archive->title . '.' . $archive->file_type
        );
    }

    /**
     * Arsipkan dokumen
     */
    public static function archiveDocument(Document $document, int $deletedByUserId)
    {
        DB::transaction(function () use ($document, $deletedByUserId) {
            Archive::create([
                'original_document_id' => $document->id,
                'title'               => $document->title,
                'file_path'           => $document->file_path,
                'file_type'           => $document->file_type,
                'file_size'           => $document->file_size,
                'original_user_id'    => $document->user_id,
                'deleted_by_user'     => $deletedByUserId,
            ]);

            $document->delete();
        });
    }

    /**
     * Cek apakah user admin
     */
    public function checkAdmin($user): bool
    {
        return method_exists($user, 'isAdmin') && $user->isAdmin();
    }
}
