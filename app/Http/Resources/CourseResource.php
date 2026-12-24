<?php

namespace App\Http\Resources;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Course
 */
class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'certificateName' => $this->certificate_name,
            'description' => $this->description,
            'category' => $this->category,
            'status' => $this->status->value,
            'documentsCount' => $this->whenCounted('documents', fn (int $count): int => $count, fn (): mixed => $this->whenCounted('publishedDocuments')),
            'studentsCount' => $this->whenCounted('students'),
            'durationHours' => $this->duration_hours,
            'instructor' => $this->instructor,
            'coverTone' => $this->cover_tone,
            'coverImage' => $this->coverImage(),
            'hasCustomCover' => $this->cover_path !== null,
        ];
    }
}
