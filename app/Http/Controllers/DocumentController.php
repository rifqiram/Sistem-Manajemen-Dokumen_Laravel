<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\DocumentService;

class DocumentController extends Controller
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    // =============================
    // LIST DOKUMEN AKTIF
    // =============================
    public function index()
    {
        $documents = $this->documentService->getActiveDocuments();
        return view('documents.index', compact('documents'));
    }

    // =============================
    // LIST ARSIP
    // =============================
    public function archived()
    {
        $archives = $this->documentService->getArchivedDocuments();
        return view('archives.index', compact('archives'));
    }

    // =============================
    // HISTORY
    // =============================
    public function history()
    {
        $logs = $this->documentService->getDocumentHistory();
        return view('documents.history', compact('logs'));
    }

    public function deleteSelectedHistory(Request $request)
    {
        $request->validate([
            'log_ids'   => 'required|array',
            'log_ids.*' => 'exists:document_logs,id',
        ]);

        $this->documentService->deleteSelectedHistory($request->log_ids);

        return back()->with('success', 'History terpilih berhasil dihapus');
    }

    // =============================
    // CRUD DOKUMEN (ADMIN)
    // =============================
    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $this->documentService->storeDocument(
            $request->only('title', 'file'),
            Auth::id()
        );

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil diupload');
    }

    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $this->documentService->updateDocument(
            $request->only('title', 'file'),
            $document
        );

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil diperbarui');
    }

    public function destroy(Document $document)
    {
        $this->documentService->archiveDocument($document, Auth::id());

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil dipindahkan ke arsip');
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
        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|mimes:pdf,doc,docx|max:5120',
        ]);

        $this->documentService->storeDocument(
            $request->only('title', 'file'),
            Auth::id()
        );

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil diupload');
    }

    // =============================
    // VIEW DOKUMEN (BLANK PAGE PDF)
    // LOG VIEW OTOMATIS & ANTI DOBEL
    // =============================
    public function view(Document $document)
    {
        return $this->documentService->view($document, Auth::id());
    }

    // =============================
    // DOWNLOAD (LOG DOWNLOAD)
    // =============================
    public function download(Document $document)
    {
        return $this->documentService->download($document, Auth::id());
    }
}
