<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Study material of a course. Its file lives on the private disk and is only
 * served through DocumentFileController.
 *
 * @property int $id
 * @property int $course_id
 * @property string $name
 * @property string $category
 * @property PublicationStatus $status
 * @property DocumentType $file_type
 * @property string|null $file_path
 * @property int $size_bytes
 * @property bool $is_sample
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Course $course
 */
#[Fillable(['name', 'category', 'status', 'file_type', 'file_path', 'size_bytes'])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_sample' => false,
    ];

    public const DISK = 'local';

    public const CATEGORIES = ['Guía', 'Manual', 'Plantilla', 'Presentación', 'Lectura', 'Rúbrica', 'Video'];

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Published documents a student may see. The demo account only gets the
     * samples, because anyone can sign in to it; real students never do.
     *
     * @param  Builder<Document>  $query
     */
    #[Scope]
    protected function visibleTo(Builder $query, User $student): void
    {
        $query->where('status', PublicationStatus::Published)->where('is_sample', $student->is_demo);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_sample' => 'boolean',
            'status' => PublicationStatus::class,
            'file_type' => DocumentType::class,
        ];
    }
}
