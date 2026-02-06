<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\User;
use App\Models\DocumentLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition()
    {
        // Pastikan ada user untuk dokumen
        $user = User::factory()->create();

        return [
            'title'       => $this->faker->sentence(3),
            'file_path'   => 'documents/' . $this->faker->uuid . '.pdf',
            'file_type'   => 'pdf',
            'file_size'   => $this->faker->numberBetween(1024, 1024 * 1024), // 1KB - 1MB
            'user_id'     => $user->id,
            'is_archived' => false,
        ];
    }

    /**
     * Assign specific user to document
     */
    public function forUser(User $user)
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}

/**
 * Factory untuk DocumentLog
 */
class DocumentLogFactory extends Factory
{
    protected $model = DocumentLog::class;

    public function definition()
    {
        // Default bikin document dan user baru kalau tidak diberikan
        $document = Document::factory()->create();
        $user = User::factory()->create();

        return [
            'document_id' => $document->id,
            'user_id' => $user->id,
            'action' => 'view', // default action
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    /**
     * Override action (view, download, etc)
     */
    public function action(string $action)
    {
        return $this->state(fn(array $attributes) => [
            'action' => $action,
        ]);
    }

    /**
     * Assign specific document
     */
    public function forDocument(Document $document)
    {
        return $this->state(fn(array $attributes) => [
            'document_id' => $document->id,
        ]);
    }

    /**
     * Assign specific user
     */
    public function forUser(User $user)
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
        ]);
    }

    /**
     * Set tanggal akses manual
     */
    public function createdAt(Carbon $date)
    {
        return $this->state(fn(array $attributes) => [
            'created_at' => $date,
            'updated_at' => $date,
        ]);
    }
}
