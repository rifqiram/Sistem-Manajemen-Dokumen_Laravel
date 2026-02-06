<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Archive;
use App\Services\ArchiveService;

class ArchiveController extends Controller
{
    protected ArchiveService $archiveService;

    public function __construct(ArchiveService $archiveService)
    {
        $this->archiveService = $archiveService;
    }

    public function index()
    {
        abort_unless($this->archiveService->checkAdmin(Auth::user()), 403);

        $archives = $this->archiveService->getAllArchives();
        return view('archives.index', compact('archives'));
    }

    public function history()
    {
        abort_unless($this->archiveService->checkAdmin(Auth::user()), 403);

        $logs = $this->archiveService->getArchiveHistory();
        return view('archives.history', compact('logs'));
    }

    public function deleteSelectedHistory(Request $request)
    {
        abort_unless($this->archiveService->checkAdmin(Auth::user()), 403);

        $request->validate([
            'log_ids' => 'required|array',
            'log_ids.*' => 'exists:document_logs,id',
        ]);

        $this->archiveService->deleteSelectedHistory($request->log_ids);
        return back()->with('success', 'History terpilih berhasil dihapus.');
    }

    public function destroy(Archive $archive)
    {
        abort_unless($this->archiveService->checkAdmin(Auth::user()), 403);

        $this->archiveService->destroyArchive($archive, Auth::id());
        return redirect()->route('archives.index')
            ->with('success', 'Arsip berhasil dihapus permanen.');
    }

    public function restore(Archive $archive)
    {
        abort_unless($this->archiveService->checkAdmin(Auth::user()), 403);

        $this->archiveService->restoreArchive($archive, Auth::id());
        return redirect()->route('archives.index')
            ->with('success', 'Dokumen berhasil dipulihkan.');
    }

    public function preview(Archive $archive)
    {
        return $this->archiveService->preview($archive);
    }

    public function download(Archive $archive)
    {
        return $this->archiveService->download($archive);
    }
}
