<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('archives', function (Blueprint $table) {
            // =========================
            // original_document_id -> nullable + nullOnDelete
            // =========================
            if (Schema::hasColumn('archives', 'original_document_id')) {
                try {
                    DB::statement('ALTER TABLE archives DROP FOREIGN KEY archives_original_document_id_foreign');
                } catch (\Exception $e) {}

                $table->unsignedBigInteger('original_document_id')->nullable()->change();
                $table->foreign('original_document_id')
                      ->references('id')
                      ->on('documents')
                      ->nullOnDelete();
            }

            // =========================
            // original_user_id -> nullable + nullOnDelete
            // =========================
            if (Schema::hasColumn('archives', 'original_user_id')) {
                try {
                    DB::statement('ALTER TABLE archives DROP FOREIGN KEY archives_original_user_id_foreign');
                } catch (\Exception $e) {}

                $table->unsignedBigInteger('original_user_id')->nullable()->change();
                $table->foreign('original_user_id')
                      ->references('id')
                      ->on('users')
                      ->nullOnDelete();
            }

            // =========================
            // deleted_by_user -> nullable + nullOnDelete
            // =========================
            if (Schema::hasColumn('archives', 'deleted_by_user')) {
                try {
                    DB::statement('ALTER TABLE archives DROP FOREIGN KEY archives_deleted_by_user_foreign');
                } catch (\Exception $e) {}

                $table->unsignedBigInteger('deleted_by_user')->nullable()->change();
                $table->foreign('deleted_by_user')
                      ->references('id')
                      ->on('users')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('archives', function (Blueprint $table) {
            // kembalikan ke default (non-nullable + cascadeOnDelete)
            foreach (['original_document_id' => 'documents', 'original_user_id' => 'users', 'deleted_by_user' => 'users'] as $col => $refTable) {
                if (Schema::hasColumn('archives', $col)) {
                    try {
                        DB::statement("ALTER TABLE archives DROP FOREIGN KEY archives_{$col}_foreign");
                    } catch (\Exception $e) {}

                    $table->unsignedBigInteger($col)->nullable(false)->change();
                    $table->foreign($col)
                          ->references('id')
                          ->on($refTable)
                          ->cascadeOnDelete();
                }
            }
        });
    }
};
