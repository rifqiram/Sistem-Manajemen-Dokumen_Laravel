<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    /**
     * DashboardController constructor.
     * Inject DashboardService untuk mengambil semua data dashboard
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Menampilkan halaman dashboard
     * 
     * Data yang dikirim ke view:
     * - totalDocuments           : total dokumen aktif
     * - latestDocuments          : 5 dokumen terbaru
     * - totalUsers               : total user (jika admin)
     * - usedStorage              : storage yang digunakan
     * - maxStorage               : kapasitas maksimal
     * - storagePercentage        : persentase storage
     * - inactiveDocumentsCount   : jumlah dokumen tidak aktif
     * - inactiveDocuments        : 5 dokumen tidak aktif terbaru
     * - mostAccessedDocuments    : 5 dokumen paling sering diakses 30 hari terakhir
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Panggil service untuk mendapatkan semua data dashboard
        $data = $this->dashboardService->getDashboardData($user);

        // Merge data user agar bisa diakses langsung di view
        return view('dashboard', array_merge(['user' => $user], $data));
    }
}
