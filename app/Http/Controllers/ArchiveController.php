<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    // =============================
    // LIST SEMUA ARSIP (ADMIN)
    // =============================
    public function index()
    {
        $user = Auth::user();
        if (!$this->checkAdmin($user)) {
            abort(403, 'Akses ditolak. Hanya admin.');
        }

        $archives = Archive::with(['originalUser', 'deleterUser'])
            ->latest()
            ->get();

        return view('archives.index', compact('archives'));
    }

    // =============================
    // HISTORY AKSES ARSIP (ADMIN)
    // =============================
    public function history()
    {
        $user = Auth::user();
        if (!$this->checkAdmin($user)) {
            abort(403, 'Akses ditolak. Hanya admin.');
        }

        $documentIds = Archive::pluck('original_document_id')->filter();

        $logs = DocumentLog::with(['document', 'user'])
            ->whereIn('document_id', $documentIds)
            ->latest()
            ->paginate(20);

        return view('archives.history', compact('logs'));
    }

    // =============================
    // ADMIN: HAPUS HISTORY TERPILIH
    // =============================
    public function deleteSelectedHistory(Request $request)
    {
        $user = Auth::user();
        if (!$this->checkAdmin($user)) {
            abort(403, 'Akses ditolak. Hanya admin.');
        }

        $request->validate([
            'log_ids'   => 'required|array',
            'log_ids.*' => 'exists:document_logs,id',
        ]);

        DocumentLog::whereIn('id', $request->log_ids)->delete();

        return back()->with('success', 'History terpilih berhasil dihapus.');
    }

    // =============================
    // ADMIN: HAPUS ARSIP PERMANEN
    // =============================
    public function destroy(Archive $archive)
    {
        $user = Auth::user();
        if (!$this->checkAdmin($user)) {
            abort(403, 'Akses ditolak. Hanya admin.');
        }

        DB::transaction(function () use ($archive, $user) {

            // hapus file fisik
            $archive->deleteFile();

            // hapus arsip
            $archive->delete();

            // log
            DocumentLog::log(
                $archive->original_document_id,
                'delete_archive',
                $user->id
            );
        });

        return redirect()->route('archives.index')
            ->with('success', 'Arsip berhasil dihapus permanen.');
    }

    // =============================
    // 🔥 PULIHKAN ARSIP KE DOKUMEN
    // =============================
    public function restore(Archive $archive)
    {
        $user = Auth::user();
        if (!$this->checkAdmin($user)) {
            abort(403, 'Akses ditolak. Hanya admin.');
        }

        DB::transaction(function () use ($archive, $user) {

            // cek apakah dokumen dengan id arsip masih ada
            $document = Document::find($archive->original_document_id);

            // tentukan user_id yang valid
            $userId = $archive->original_user_id ?? $user->id; // fallback ke admin saat user hilang

            if ($document) {
                // update dokumen yang ada
                $document->update([
                    'title'       => $archive->title,
                    'file_path'   => $archive->file_path,
                    'file_type'   => $archive->file_type,
                    'file_size'   => $archive->file_size,
                    'user_id'     => $userId,
                    'is_archived' => false,
                ]);
            } else {
                // create dokumen baru (id auto increment)
                $document = Document::create([
                    'title'       => $archive->title,
                    'file_path'   => $archive->file_path,
                    'file_type'   => $archive->file_type,
                    'file_size'   => $archive->file_size,
                    'user_id'     => $userId,
                    'is_archived' => false,
                ]);
            }

            // hapus arsip setelah restore
            $archive->delete();

            // log restore
            DocumentLog::log(
                $document->id,
                'restore_document',
                $user->id
            );
        });

        return redirect()->route('archives.index')
            ->with('success', 'Dokumen berhasil dipulihkan.');
    }

    // =============================
    // PREVIEW ARSIP
    // =============================
    public function preview(Archive $archive)
    {
        if ($this->isPdf($archive)) {
            return $this->viewPdf($archive);
        }

        if ($this->isWord($archive)) {
            return redirect(
                'https://docs.google.com/gview?url=' .
                urlencode($this->fileUrl($archive)) .
                '&embedded=true'
            );
        }

        abort(403, 'Preview tidak tersedia.');
    }

    // =============================
    // VIEW PDF ARSIP
    // =============================
    public function viewPdf(Archive $archive)
    {
        $filePath = storage_path('app/public/' . $archive->file_path);
        abort_unless(file_exists($filePath), 404);

        DocumentLog::log(
            $archive->original_document_id,
            'view_archive'
        );

        return response()->file($filePath);
    }

    // =============================
    // DOWNLOAD ARSIP
    // =============================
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

    // =============================
    // UTILITY
    // =============================
    private function isPdf(Archive $archive): bool
    {
        return strtolower($archive->file_type) === 'pdf';
    }

    private function isWord(Archive $archive): bool
    {
        return in_array(strtolower($archive->file_type), ['doc', 'docx']);
    }

    private function fileUrl(Archive $archive): string
    {
        return Storage::url($archive->file_path);
    }

    // =============================
    // 🔥 ARSIPKAN DOCUMENT (PINDAH)
    // =============================
    public static function archiveDocument($document, $deletedByUserId)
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

            // 🔥 pindahkan = hapus dari document
            $document->delete();
        });
    }

    // =============================
    // HELPER
    // =============================
    private function checkAdmin($user): bool
    {
        return method_exists($user, 'isAdmin') && $user->isAdmin();
    }
}
