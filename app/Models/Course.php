<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property string|null $certificate_name
 * @property string $description
 * @property string $category
 * @property PublicationStatus $status
 * @property int $duration_hours
 * @property string $instructor
 * @property string $cover_tone
 * @property string|null $cover_path
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['slug', 'name', 'certificate_name', 'description', 'category', 'status', 'duration_hours', 'instructor', 'cover_tone', 'cover_path'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    /**
     * Courses are identified by their slug in URLs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<Document, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Documents students of the course can open.
     *
     * @return HasMany<Document, $this>
     */
    public function publishedDocuments(): HasMany
    {
        return $this->documents()->where('status', PublicationStatus::Published);
    }

    /**
     * Students enrolled in the course.
     *
     * @return BelongsToMany<User, $this>
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot(['progress', 'current_lesson'])->withTimestamps();
    }

    /**
     * Name printed on the certificates, when it differs from the course name.
     */
    public function nameOnCertificate(): string
    {
        return $this->certificate_name ?? $this->name;
    }

    /**
     * Cover photo: the uploaded one or, by default, the file in
     * public/images/courses named after the slug, if there is one.
     */
    public function coverImage(): ?string
    {
        if ($this->cover_path !== null) {
            return '/storage/'.$this->cover_path;
        }

        foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
            $path = "images/courses/{$this->slug}.{$extension}";

            if (is_file(public_path($path))) {
                return '/'.$path.'?v='.filemtime(public_path($path));
            }
        }

        return null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PublicationStatus::class,
        ];
    }
}
