<?php

namespace App\Models;

use App\Enums\CertificateStatus;
use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Certificate authorized by an administrator. The names are kept as they were
 * on the day it was issued.
 *
 * @property int $id
 * @property int $course_id
 * @property int $user_id
 * @property int|null $issued_by
 * @property string $student_name
 * @property string $course_name
 * @property CertificateStatus $status
 * @property Carbon $issued_at
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 * @property-read Course $course
 * @property-read User $student
 * @property-read User|null $issuer
 */
#[Fillable(['course_id', 'user_id', 'issued_by', 'student_name', 'course_name', 'status', 'issued_at'])]
class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory;

    /**
     * Certificates are dated in the academy's time zone.
     */
    public const TIME_ZONE = 'America/Managua';

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Administrator who authorized the certificate.
     *
     * @return BelongsTo<User, $this>
     */
    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Reference that identifies the certificate, for example CN-2026-00012.
     */
    public function code(): string
    {
        return sprintf('CN-%d-%05d', $this->created_at->year, $this->id);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CertificateStatus::class,
            'issued_at' => 'date',
        ];
    }
}
