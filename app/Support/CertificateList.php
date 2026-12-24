<?php

namespace App\Support;

use App\Enums\CertificateStatus;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;

/**
 * Certificates together with the enrollments that do not have one yet.
 *
 * @phpstan-type CertificateRow array{key: string, id: int|null, code: string|null, courseSlug: string, courseName: string, studentId: int, studentName: string, issuedAt: string|null, issuedBy: string|null, status: string}
 */
class CertificateList
{
    /**
     * Every enrollment and certificate, pending ones first.
     *
     * @return list<CertificateRow>
     */
    public static function forStaff(): array
    {
        $certificates = Certificate::query()->with(['course', 'issuer'])->latest('issued_at')->latest('id')->get();
        $certified = $certificates->map(fn (Certificate $certificate): string => self::key($certificate->course_id, $certificate->user_id))->flip();
        $rows = [];

        foreach (Course::query()->with('students')->orderBy('id')->get() as $course) {
            foreach ($course->students as $student) {
                if (! $certified->has(self::key($course->id, $student->id))) {
                    $rows[] = self::pendingRow($course, $student);
                }
            }
        }

        return [...$rows, ...$certificates->map(fn (Certificate $certificate): array => self::row($certificate))->values()->all()];
    }

    /**
     * Certificates of a student and the courses still waiting for one.
     *
     * @return list<CertificateRow>
     */
    public static function forStudent(User $student): array
    {
        $certificates = $student->certificates()->with('course')->latest('issued_at')->latest('id')->get();

        $pending = $student->availableCourses()
            ->whereNotIn('courses.id', $certificates->pluck('course_id'))
            ->get()
            ->map(fn (Course $course): array => self::pendingRow($course, $student));

        return [
            ...$certificates->map(fn (Certificate $certificate): array => [...self::row($certificate), 'issuedBy' => null])->values()->all(),
            ...$pending->values()->all(),
        ];
    }

    private static function key(int $courseId, int $studentId): string
    {
        return "{$courseId}-{$studentId}";
    }

    /**
     * @return CertificateRow
     */
    private static function row(Certificate $certificate): array
    {
        return [
            'key' => self::key($certificate->course_id, $certificate->user_id),
            'id' => $certificate->id,
            'code' => $certificate->code(),
            'courseSlug' => $certificate->course->slug,
            'courseName' => $certificate->course->name,
            'studentId' => $certificate->user_id,
            'studentName' => $certificate->student_name,
            'issuedAt' => $certificate->issued_at->toDateString(),
            'issuedBy' => $certificate->issuer?->name,
            'status' => $certificate->status->value,
        ];
    }

    /**
     * @return CertificateRow
     */
    private static function pendingRow(Course $course, User $student): array
    {
        return [
            'key' => self::key($course->id, $student->id),
            'id' => null,
            'code' => null,
            'courseSlug' => $course->slug,
            'courseName' => $course->name,
            'studentId' => $student->id,
            'studentName' => $student->name,
            'issuedAt' => null,
            'issuedBy' => null,
            'status' => CertificateStatus::Pending->value,
        ];
    }
}
