<?php

namespace Database\Factories;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Course;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'name' => fake()->sentence(3),
            'category' => 'Guía',
            'status' => PublicationStatus::Published,
            'file_type' => DocumentType::Pdf,
            'file_path' => null,
            'size_bytes' => 1024,
        ];
    }

    /**
     * Store a real file for the document on the private disk.
     */
    public function withFile(string $contents = '%PDF-1.4 contenido'): static
    {
        return $this->state(function (array $attributes) use ($contents): array {
            $path = 'documents/'.Str::uuid().'.pdf';
            Storage::disk(Document::DISK)->put($path, $contents);

            return ['file_path' => $path];
        });
    }
}
