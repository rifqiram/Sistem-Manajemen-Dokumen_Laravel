<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // =============================
    // LIST SEMUA DOKUMEN AKTIF
    // =============================
    public function index()
    {
        $documents = Document::with(['user', 'logs'])
            ->where('is_archived', false)
            ->latest()
            ->get();

        return view('documents.index', compact('documents'));
    }

    // =============================
    // LIHAT DOKUMEN ARSIP
    // =============================
    public function archived()
    {
        $archives = Archive::with(['originalUser', 'deleterUser'])
            ->latest()
            ->get();

        return view('archives.index', compact('archives'));
    }

    // =============================
    // HISTORY DOKUMEN
    // =============================
    public function history()
    {
        $logs = DocumentLog::with(['document', 'user'])
            ->latest()
            ->paginate(20);

        return view('documents.history', compact('logs'));
    }

    // =============================
    // HAPUS HISTORY TERPILIH (ADMIN)
    // =============================
    public function deleteSelectedHistory(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'log_ids'   => 'required|array',
            'log_ids.*' => 'exists:document_logs,id',
        ]);

        DocumentLog::whereIn('id', $request->log_ids)->delete();

        return back()->with('success', 'History terpilih berhasil dihapus');
    }

    // =============================
    // FORM UPLOAD DOKUMEN (ADMIN)
    // =============================
    public function create()
    {
        return view('documents.create');
    }

    // =============================
    // SIMPAN DOKUMEN (ADMIN)
    // =============================
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('file');

        $document = Document::create([
            'title'       => $request->title,
            'file_path'   => $file->store('documents', 'public'),
            'file_type'   => strtolower($file->getClientOriginalExtension()),
            'file_size'   => $file->getSize(),
            'user_id'     => Auth::id(),
            'is_archived' => false,
        ]);

        DocumentLog::log($document->id, 'create', Auth::id());

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil diupload');
    }

    // =============================
    // FORM EDIT
    // =============================
    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    // =============================
    // UPDATE DOKUMEN
    // =============================
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($document->file_path);

            $file = $request->file('file');
            $document->file_path = $file->store('documents', 'public');
            $document->file_type = strtolower($file->getClientOriginalExtension());
            $document->file_size = $file->getSize();
        }

        $document->title = $request->title;
        $document->save();

        DocumentLog::log($document->id, 'update', Auth::id());

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil diperbarui');
    }

    // =============================
    // HAPUS DOKUMEN → MASUK ARSIP
    // =============================
    public function destroy(Document $document)
    {
        $this->authorizeAdmin();

        if ($document->is_archived) {
            return back()->with('error', 'Dokumen sudah diarsipkan');
        }

        DB::transaction(function () use ($document) {

            $exists = Archive::where('original_document_id', $document->id)->exists();
            if ($exists) {
                throw new \Exception('Dokumen sudah ada di arsip');
            }

            $document->moveToArchive(Auth::id());
            $document->update(['is_archived' => true]);

            DocumentLog::log($document->id, 'archive', Auth::id());
        });

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil dipindahkan ke arsip');
    }
// =============================
// RESTORE ARSIP → DOKUMEN AKTIF
// =============================
public function restore(Archive $archive)
{
    $this->authorizeAdmin();

    DB::transaction(function () use ($archive) {

        // Ambil dokumen asli
        $document = Document::find($archive->original_document_id);

        if (!$document) {
            throw new \Exception('Dokumen asli tidak ditemukan');
        }

        // Update dokumen supaya aktif kembali
        $document->update([
            'is_archived' => false,
        ]);

        // ✅ Catat log RESTORE sekali saja
        DocumentLog::log($document->id, 'restore', Auth::id());

        // Hapus arsip
        $archive->delete();
    });

    return redirect()->route('documents.index')
        ->with('success', 'Dokumen berhasil direstore ke daftar aktif');
}


    // =============================
    // HAPUS PERMANEN DARI ARSIP
    // =============================
    public function destroyArchive(Archive $archive)
    {
        $this->authorizeAdmin();

        DB::transaction(function () use ($archive) {
            $archive->deleteFile();
            DocumentLog::log($archive->original_document_id, 'force_delete', Auth::id());
            $archive->delete();
        });

        return redirect()->route('archives.index')
            ->with('success', 'Arsip dokumen berhasil dihapus permanen');
    }

// =============================
// PREVIEW
// =============================
public function preview(Document $document)
{
    if ($document->is_archived) {
        return back()->with('error', 'Dokumen sudah diarsipkan');
    }

    // ✅ Log view dulu
    DocumentLog::logView($document->id);

    $filePath = Storage::disk('public')->path($document->file_path);
    abort_unless(file_exists($filePath), 404);

    if ($document->isPdf()) {
        // Kirim PDF ke browser
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    // DOC/DOCX → tampilkan inline browser
    return response()->file($filePath, [
        'Content-Disposition' => 'inline; filename="' . $document->title . '.' . $document->file_type . '"',
    ]);
}


// =============================
// VIEW PDF
// =============================
    public function viewPdf(Document $document)
    {
        $filePath = Storage::disk('public')->path($document->file_path);
        abort_unless(file_exists($filePath), 404);

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function logViewAjax(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
        ]);

        DocumentLog::logView($request->document_id);

        return response()->json(['success' => true]);
    }



    // =============================
    // DOWNLOAD
    // =============================
    public function download(Document $document)
    {
        $filePath = Storage::disk('public')->path($document->file_path);
        abort_unless(file_exists($filePath), 404);

        DocumentLog::logDownload($document->id);

        return response()->download(
            $filePath,
            $document->title . '.' . $document->file_type
        );
    }

    // =============================
    // STAFF UPLOAD
    // =============================
    public function staffCreate()
    {
        return view('documents.staff_create');
    }

    public function staffStore(Request $request)
    {
        $this->authorizeStaff();

        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $file = $request->file('file');

        $document = Document::create([
            'title'       => $request->title,
            'file_path'   => $file->store('documents', 'public'),
            'file_type'   => strtolower($file->getClientOriginalExtension()),
            'file_size'   => $file->getSize(),
            'user_id'     => Auth::id(),
            'is_archived' => false,
        ]);

        DocumentLog::log($document->id, 'create', Auth::id());

        return redirect()->route('documents.index')
            ->with('success', 'Dokumen berhasil diupload');
    }

    // =============================
    // HELPERS
    // =============================
    private function authorizeAdmin()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    private function authorizeStaff()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'staff',
            403
        );
    }
}
