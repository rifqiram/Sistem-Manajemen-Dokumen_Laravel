<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
use App\Models\DocumentLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PopularDocumentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_calculates_popular_document_score_correctly()
    {
        // =============================
        // 1️⃣ Buat user
        // =============================
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // =============================
        // 2️⃣ Buat dokumen manual
        // =============================
        $docA = Document::create([
            'title' => 'Dokumen A',
            'file_path' => 'documents/docA.pdf',
            'file_type' => 'pdf',
            'file_size' => 100 * 1024, // 100 KB
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        $docB = Document::create([
            'title' => 'Dokumen B',
            'file_path' => 'documents/docB.pdf',
            'file_type' => 'pdf',
            'file_size' => 200 * 1024, // 200 KB
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        // =============================
        // 3️⃣ Buat log akses manual (30 hari terakhir)
        // =============================

        // Dokumen A → view=2, download=1 → total 4
        DocumentLog::create([
            'document_id' => $docA->id,
            'user_id' => $user->id,
            'action' => 'view',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(5),
        ]);

        DocumentLog::create([
            'document_id' => $docA->id,
            'user_id' => $user->id,
            'action' => 'view',
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()->subDays(3),
        ]);

        DocumentLog::create([
            'document_id' => $docA->id,
            'user_id' => $user->id,
            'action' => 'download',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // Dokumen B → view=1, download=2 → total 5
        DocumentLog::create([
            'document_id' => $docB->id,
            'user_id' => $user->id,
            'action' => 'view',
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(2),
        ]);

        DocumentLog::create([
            'document_id' => $docB->id,
            'user_id' => $user->id,
            'action' => 'download',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        DocumentLog::create([
            'document_id' => $docB->id,
            'user_id' => $user->id,
            'action' => 'download',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // =============================
        // 4️⃣ Hitung skor popularitas
        // =============================
        $popularDocuments = Document::query()
            ->whereIn('documents.id', [$docA->id, $docB->id])
            ->leftJoin('document_logs', function ($join) {
                $join->on('documents.id', '=', 'document_logs.document_id')
                    ->whereIn('document_logs.action', ['view', 'download'])
                    ->where('document_logs.created_at', '>=', now()->subDays(30));
            })
            ->select(
                'documents.id',
                'documents.title',
                DB::raw("
                    COALESCE(SUM(
                        CASE
                            WHEN document_logs.action = 'download' THEN 2
                            WHEN document_logs.action = 'view' THEN 1
                            ELSE 0
                        END
                    ), 0) AS popularity_score
                ")
            )
            ->groupBy('documents.id', 'documents.title')
            ->orderByDesc('popularity_score')
            ->get();

        // =============================
        // 5️⃣ Assertions
        // =============================
        $this->assertCount(2, $popularDocuments);

        $this->assertEquals('Dokumen B', $popularDocuments[0]->title);
        $this->assertEquals(5, (int) $popularDocuments[0]->popularity_score);

        $this->assertEquals('Dokumen A', $popularDocuments[1]->title);
        $this->assertEquals(4, (int) $popularDocuments[1]->popularity_score);
    }
}
