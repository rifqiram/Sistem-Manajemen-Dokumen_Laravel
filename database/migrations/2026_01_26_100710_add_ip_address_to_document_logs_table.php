<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('document_logs', function (Blueprint $table) {

            // Tambah kolom ip_address jika belum ada
            if (!Schema::hasColumn('document_logs', 'ip_address')) {
                $table->string('ip_address')->nullable()->after('action');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_logs', function (Blueprint $table) {

            if (Schema::hasColumn('document_logs', 'ip_address')) {
                $table->dropColumn('ip_address');
            }

        });
    }
};
