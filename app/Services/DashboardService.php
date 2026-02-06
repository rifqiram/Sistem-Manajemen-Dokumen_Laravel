<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Carbon\Carbon;

class DashboardService
{
    public function getDashboardData(User $user): array
    {
        $now = Carbon::now()->timestamp;

        // Ambil dokumen + logs
        $documents = Document::with('logs', 'user')
            ->where('is_archived', false)
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->get();

        // TOTAL DOKUMEN
        $totalDocuments = $this->calculateTotalDocuments($documents);

        // DOKUMEN TERBARU
        $latestDocuments = $documents
            ->sortByDesc(fn ($doc) => $this->toTimestamp($doc->created_at))
            ->take(5)
            ->values();

        // TOTAL USER
        $totalUsers = $user->role === 'admin' ? User::count() : null;

        // STORAGE
        $storage = $this->calculateStorage($documents, $user->role);

        // INACTIVE
        $inactiveDocuments = $this->calculateInactiveDocuments($documents, $now)->take(5);

        // MOST ACCESSED
        $mostAccessedDocuments = $this->calculateMostAccessed($documents, $now)->take(5);

        // POPULAR
        $popularDocuments = $this->calculatePopularity($documents)->take(5);

        return [
            'totalDocuments' => $totalDocuments,
            'latestDocuments' => $latestDocuments,
            'totalUsers' => $totalUsers,
            'usedStorage' => $storage->used,
            'maxStorage' => $storage->max,
            'storagePercentage' => $storage->percentage,
            'inactiveDocuments' => $inactiveDocuments,
            'mostAccessedDocuments' => $mostAccessedDocuments,
            'popularDocuments' => $popularDocuments,
        ];
    }

    /* =============================
     | LOGIC MURNI (TESTABLE)
     ============================= */

    public function calculateTotalDocuments($documents): int
    {
        return $documents->count();
    }

    public function calculateStorage($documents, string $role)
    {
        $used = $documents->sum('file_size');
        $max = $role === 'admin'
            ? 15 * 1024 * 1024 * 1024
            : 1 * 1024 * 1024 * 1024;

        return (object) [
            'used' => $used,
            'max' => $max,
            'percentage' => $max > 0 ? round(($used / $max) * 100, 2) : 0,
        ];
    }

    public function calculateInactiveDocuments($documents, int $now)
    {
        $limit = $now - 86400; // 1 hari
    
        return $documents
            ->map(function ($doc) {
    
                $logs = $doc->logs->whereIn('action', ['view','download']);
    
                if ($logs->isEmpty()) {
                    $doc->last_accessed_at = null;
                    return $doc;
                }
    
                $last = $logs->max('created_at');
                $doc->last_accessed_at = $last;
    
                return $doc;
            })
            ->filter(function ($doc) use ($limit) {
                if (!$doc->last_accessed_at) return true;
    
                return $this->toTimestamp($doc->last_accessed_at) < $limit;
            })
            ->sortBy(fn ($doc) =>
                $doc->last_accessed_at
                    ? $this->toTimestamp($doc->last_accessed_at)
                    : 0
            );
    }


    public function calculateMostAccessed($documents, int $now)
    {
        $limit = $now - (86400 * 30);

        return $documents
            ->map(function ($doc) use ($limit) {
                $doc->access_count = $doc->logs
                    ->whereIn('action', ['view','download'])
                    ->filter(fn ($log) => $this->toTimestamp($log->created_at) >= $limit)
                    ->count();

                return $doc;
            })
            ->sortByDesc('access_count');
    }


    public function calculatePopularity($documents)
    {
        return $documents
            ->map(function ($doc) {
                // hitung skor
                $doc->popularity_score = $doc->logs->sum(fn($log) => match($log->action) {
                    'download' => 2,
                    'view' => 1,
                    default => 0,
                });

                // hitung jumlah download
                $doc->download_count = $doc->logs->where('action', 'download')->count();

                // pastikan ada created_at untuk aturan tiebreak
                $doc->created_at = $doc->created_at ?? 0;

                return $doc;
            })
            ->sort(function ($a, $b) {
                // 1️⃣ popularity score
                if ($a->popularity_score !== $b->popularity_score) {
                    return $b->popularity_score <=> $a->popularity_score;
                }

                // 2️⃣ jumlah download
                if ($a->download_count !== $b->download_count) {
                    return $b->download_count <=> $a->download_count;
                }

                // 3️⃣ created_at lebih lama dulu
                if ($a->created_at !== $b->created_at) {
                    return $a->created_at <=> $b->created_at;
                }

                // 4️⃣ id terkecil
                return $a->id <=> $b->id;
            })
            ->values(); // reset index
    }



    /* =============================
     |           HELPER 
     ============================= */

    private function toTimestamp($value): int
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->getTimestamp();
        }

        return (int) $value;
    }
}
