<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
use App\Models\DocumentLog;
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class AccessDocument30DaysTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardService $dashboardService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dashboardService = app(DashboardService::class);
    }

    #[Test]
    public function it_returns_popular_documents_with_correct_score(): void
    {
        // =============================
        // 1️⃣ User
        // =============================
        $user = User::create([
            'name' => 'User Test',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // =============================
        // 2️⃣ Documents
        // =============================
        $doc1 = Document::create([
            'title' => 'Dokumen 1',
            'file_path' => 'documents/doc1.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        $doc2 = Document::create([
            'title' => 'Dokumen 2',
            'file_path' => 'documents/doc2.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        $doc3 = Document::create([
            'title' => 'Dokumen 3',
            'file_path' => 'documents/doc3.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        // =============================
        // 3️⃣ Logs (PASTI dalam 30 hari)
        // =============================
        $now = Carbon::now();

        // Dokumen 1 → 5 view + 1 download = 7
        for ($i = 0; $i < 5; $i++) {
            DocumentLog::create([
                'document_id' => $doc1->id,
                'user_id' => $user->id,
                'action' => 'view',
                'created_at' => $now->copy()->subDays(5),
            ]);
        }

        DocumentLog::create([
            'document_id' => $doc1->id,
            'user_id' => $user->id,
            'action' => 'download',
            'created_at' => $now->copy()->subDays(3),
        ]);

        // Dokumen 2 → 3 view = 3
        for ($i = 0; $i < 3; $i++) {
            DocumentLog::create([
                'document_id' => $doc2->id,
                'user_id' => $user->id,
                'action' => 'view',
                'created_at' => $now->copy()->subDays(7),
            ]);
        }

        // Dokumen 3 → 7 view + 2 download = 11
        for ($i = 0; $i < 7; $i++) {
            DocumentLog::create([
                'document_id' => $doc3->id,
                'user_id' => $user->id,
                'action' => 'view',
                'created_at' => $now->copy()->subDays(2),
            ]);
        }

        for ($i = 0; $i < 2; $i++) {
            DocumentLog::create([
                'document_id' => $doc3->id,
                'user_id' => $user->id,
                'action' => 'download',
                'created_at' => $now->copy()->subDays(1),
            ]);
        }

        // =============================
        // 4️⃣ Call Dashboard Service
        // =============================
        $data = $this->dashboardService->getDashboardData($user);
        $popularDocuments = $data['popularDocuments'];

        // =============================
        // 5️⃣ Urutan
        // =============================
        $this->assertCount(3, $popularDocuments);
        $this->assertEquals($doc3->id, $popularDocuments[0]->id);
        $this->assertEquals($doc1->id, $popularDocuments[1]->id);
        $this->assertEquals($doc2->id, $popularDocuments[2]->id);

        // =============================
        // 6️⃣ Skor popularity
        // =============================
        $this->assertEquals(
            [11, 7, 3],
            $popularDocuments->pluck('popularity_score')->map(fn ($v) => (int) $v)->toArray()
        );

        // =============================
        // 7️⃣ Struktur data
        // =============================
        foreach ($popularDocuments as $doc) {
            $this->assertNotNull($doc->id);
            $this->assertNotNull($doc->title);
            $this->assertNotNull($doc->user);
        }
    }
}
