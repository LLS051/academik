<?php

namespace App\Http\Resources;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

/**
 * @mixin Document
 */
class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'courseSlug' => $this->course->slug,
            'courseName' => $this->course->name,
            'fileType' => $this->file_type->value,
            'sizeLabel' => Number::fileSize($this->size_bytes, maxPrecision: 1),
            'updatedAt' => $this->updated_at?->toDateString(),
            'status' => $this->status->value,
            'isSample' => $this->is_sample,
            'hasFile' => $this->file_path !== null,
        ];
    }
}
