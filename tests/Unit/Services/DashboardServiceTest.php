<?php

namespace Tests\Unit\Dashboard;

use Tests\TestCase;
use App\Services\DashboardService;

class DashboardServiceTest extends TestCase
{
    protected DashboardService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardService();
    }

    public function test_dashboard_service_with_array_data()
    {
        // Gunakan timestamp integer sederhana
        $now = time();

        $documents = collect([
            (object)[
                'id' => 1,
                'file_size' => 500,
                'created_at' => $now - 200000,
                'logs' => collect([
                    (object)['action' => 'view', 'created_at' => $now - 90000],
                    (object)['action' => 'download', 'created_at' => $now - 90000],
                ]),
            ],
            (object)[
                'id' => 2,
                'file_size' => 300,
                'created_at' => $now - 150000,
                'logs' => collect([]), // tidak pernah diakses
            ],
            (object)[
                'id' => 3,
                'file_size' => 200,
                'created_at' => $now - 100000,
                'logs' => collect([
                    (object)['action' => 'view', 'created_at' => $now - 80000],
                    (object)['action' => 'download', 'created_at' => $now - 80000],
                    (object)['action' => 'download', 'created_at' => $now - 70000],
                ]),
            ],
        ]);
        
        // dd($documents);

        // ==============================
        // TOTAL DOCUMENTS
        // ==============================
        $this->assertEquals(3, $this->service->calculateTotalDocuments($documents));

        // ==============================
        // STORAGE
        // ==============================
        $storage = $this->service->calculateStorage($documents, 'admin');
        $this->assertEquals(1000, $storage->used); // 1000
        $this->assertEquals(15 * 1024 * 1024 * 1024, $storage->max);

        // ==============================
        // INACTIVE DOCUMENTS (>1 hari terakhir diakses atau never accessed)
        // ==============================
        $inactive = $this->service->calculateInactiveDocuments($documents, $now);
        $inactiveIds = $inactive->pluck('id')->toArray();

        // doc1 terakhir diakses >1 hari, doc2 never accessed → muncul keduanya
        $this->assertCount(2, $inactive);
        $this->assertContains(1, $inactiveIds);
        $this->assertContains(2, $inactiveIds);

        // ==============================
        // MOST ACCESSED (30 hari)
        // ==============================
        $mostAccessed = $this->service->calculateMostAccessed($documents, $now);

        // doc3: 3 logs terakhir 30 hari
        $this->assertEquals(3, $mostAccessed->first()->id);
        $this->assertEquals(3, $mostAccessed->first()->access_count);

        // ==============================
        // POPULARITY
        // ==============================
        $popular = $this->service->calculatePopularity($documents);

        // doc3: download 2 + view 1 = 5
        // doc1: download 1 + view 1 = 3
        // doc2: 0
        $this->assertEquals(5, $popular->first()->popularity_score);
        $this->assertEquals(3, $popular->get(1)->popularity_score);
        $this->assertEquals(0, $popular->last()->popularity_score);

        // cek urutan ID sesuai rules: popularity -> download_count -> created_at -> id
        $this->assertEquals([3, 1, 2], $popular->pluck('id')->toArray());
    }
}
