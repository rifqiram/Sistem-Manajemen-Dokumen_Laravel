<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
use App\Models\DocumentLog;
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;


/**
 * @method void actingAs(\App\Models\User $user)
 */
class InactiveDocumentTest extends TestCase
    {
        use RefreshDatabase;

        protected DashboardService $dashboardService;

        protected function setUp(): void
        {
            parent::setUp();
            $this->dashboardService = app(DashboardService::class);
        }

        #[Test]
        public function it_returns_documents_not_accessed_for_1_day_or_never(): void
        {
        // =============================
        // 1️⃣ User
        // =============================
        $user = User::factory()->create([
            'role' => 'staff',
        ]);

        // 🔥 PENTING
        $this->actingAs($user);

        $now = Carbon::now();

        // =============================
        // 2️⃣ Documents
        // =============================

        // Never accessed
        $docNever = Document::factory()->create([
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        // Last accessed 2 days ago
        $docOld = Document::factory()->create([
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        DocumentLog::factory()->create([
            'document_id' => $docOld->id,
            'user_id' => $user->id,
            'action' => 'view',
            'created_at' => $now->copy()->subDays(2),
        ]);

        // Accessed 12 hours ago (ACTIVE)
        $docRecent = Document::factory()->create([
            'user_id' => $user->id,
            'is_archived' => false,
        ]);

        DocumentLog::factory()->create([
            'document_id' => $docRecent->id,
            'user_id' => $user->id,
            'action' => 'view',
            'created_at' => $now->copy()->subHours(12),
        ]);

        // =============================
        // 3️⃣ Call service
        // =============================
        $data = $this->dashboardService->getDashboardData($user);
        $inactiveDocuments = $data['inactiveDocuments'];

        $inactiveIds = $inactiveDocuments->pluck('id')->toArray();

        // =============================
        // 4️⃣ Assertions
        // =============================
        $this->assertContains($docNever->id, $inactiveIds);
        $this->assertContains($docOld->id, $inactiveIds);
        $this->assertNotContains($docRecent->id, $inactiveIds);
    }
}
