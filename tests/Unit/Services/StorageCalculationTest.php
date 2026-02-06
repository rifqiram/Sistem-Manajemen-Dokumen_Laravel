<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class StorageCalculationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_storage_calculates_all_active_documents()
    {
        // =============================
        // 1️⃣ Buat admin user
        // =============================
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // =============================
        // 2️⃣ Buat dokumen langsung lewat array
        // =============================
        Document::create([
            'title' => 'Dokumen 1',
            'file_path' => 'documents/doc1.pdf',
            'file_type' => 'pdf',
            'file_size' => 500 * 1024 * 1024, // 500 MB
            'user_id' => $admin->id,
            'is_archived' => false,
        ]);

        Document::create([
            'title' => 'Dokumen 2',
            'file_path' => 'documents/doc2.pdf',
            'file_type' => 'pdf',
            'file_size' => 300 * 1024 * 1024, // 300 MB
            'user_id' => $admin->id,
            'is_archived' => false,
        ]);

        // =============================
        // 3️⃣ Hitung total storage
        // =============================
        $used = Document::where('is_archived', false)->sum('file_size');

        // =============================
        // 4️⃣ Assert hasil
        // =============================
        $this->assertEquals(800 * 1024 * 1024, $used);
    }

    #[Test]
    public function staff_storage_only_counts_own_documents()
    {
        // =============================
        // 1️⃣ Buat 2 staff user
        // =============================
        $staff = User::create([
            'name' => 'Staff 1',
            'email' => 'staff1@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $other = User::create([
            'name' => 'Staff 2',
            'email' => 'staff2@example.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // =============================
        // 2️⃣ Buat dokumen untuk masing-masing user
        // =============================
        Document::create([
            'title' => 'Staff Doc 1',
            'file_path' => 'documents/staff1_doc1.pdf',
            'file_type' => 'pdf',
            'file_size' => 200 * 1024 * 1024, // 200 MB
            'user_id' => $staff->id,
            'is_archived' => false,
        ]);

        Document::create([
            'title' => 'Staff Doc 2',
            'file_path' => 'documents/staff2_doc1.pdf',
            'file_type' => 'pdf',
            'file_size' => 300 * 1024 * 1024, // 300 MB
            'user_id' => $other->id,
            'is_archived' => false,
        ]);

        // =============================
        // 3️⃣ Hitung total storage untuk staff tertentu
        // =============================
        $used = Document::where('user_id', $staff->id)
            ->where('is_archived', false)
            ->sum('file_size');

        // =============================
        // 4️⃣ Assert hasil
        // =============================
        $this->assertEquals(200 * 1024 * 1024, $used);
    }

    #[Test]
    public function storage_percentage_is_zero_if_max_is_zero()
    {
        $used = 1000;
        $max  = 0;

        $percentage = $max > 0 ? ($used / $max) * 100 : 0;

        $this->assertEquals(0, $percentage);
    }
}
