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
        Schema::create('document_logs', function (Blueprint $table) {
            $table->id();

            // relasi ke dokumen
            $table->foreignId('document_id')
                  ->nullable() // bisa null jika dokumen sudah dihapus atau diarsip
                  ->constrained('documents')
                  ->nullOnDelete(); // kalau dokumen dihapus, document_id = null

            // relasi ke user
            $table->foreignId('user_id')
                  ->nullable() // bisa null jika user dihapus
                  ->constrained('users')
                  ->nullOnDelete(); // kalau user dihapus, user_id = null

            // aksi: view / download / create / update / delete / archive
            $table->string('action', 20);

            // simpan IP address user (nullable)
            $table->string('ip_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_logs');
    }
};
