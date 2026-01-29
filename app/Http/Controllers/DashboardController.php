<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // =============================
        // TOTAL DOKUMEN AKTIF
        // =============================
        $totalDocuments = Document::where('is_archived', false)->count();

        // =============================
        // DOKUMEN TERBARU (5 TERAKHIR)
        // =============================
        $latestDocuments = Document::with('user')
            ->where('is_archived', false)
            ->latest()
            ->take(5)
            ->get();

        // =============================
        // TOTAL USER (ADMIN ONLY)
        // =============================
        $totalUsers = $user->role === 'admin'
            ? User::count()
            : null;

        // =============================
        // STORAGE BERDASARKAN ROLE
        // =============================

        if ($user->role === 'admin') {

            // ADMIN: hitung semua dokumen aktif
            $usedStorage = Document::where('is_archived', false)
                ->sum('file_size');

            $maxStorage = 15 * 1024 * 1024 * 1024; // 15 GB

        } else {

            // STAFF: hanya dokumen milik sendiri
            $usedStorage = Document::where('is_archived', false)
                ->where('user_id', $user->id)
                ->sum('file_size');

            $maxStorage = 1 * 1024 * 1024 * 1024; // 1 GB
        }

        // =============================
        // PERSENTASE STORAGE
        // =============================
        $storagePercentage = $maxStorage > 0
            ? round(($usedStorage / $maxStorage) * 100, 2)
            : 0;

        return view('dashboard', compact(
            'user',
            'totalDocuments',
            'latestDocuments',
            'totalUsers',
            'usedStorage',
            'maxStorage',
            'storagePercentage'
        ));
    }
}
