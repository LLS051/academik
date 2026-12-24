<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Document;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Latest additions to the academy, for the administrative dashboard.
 */
class RecentActivity
{
    private const LIMIT = 7;

    /**
     * @return list<array{id: string, type: string, title: string, description: string, occurredAt: string}>
     */
    public static function latest(): array
    {
        $students = User::query()->where('role', UserRole::Student)->latest()->limit(self::LIMIT)->get()
            ->map(fn (User $student): array => self::entry('user', $student->id, 'Nuevo alumno registrado', $student->name, $student->created_at));

        $courses = Course::query()->latest()->limit(self::LIMIT)->get()
            ->map(fn (Course $course): array => self::entry('course', $course->id, 'Curso creado', $course->name, $course->created_at));

        $documents = Document::query()->with('course')->latest()->limit(self::LIMIT)->get()
            ->map(fn (Document $document): array => self::entry('document', $document->id, 'Documento agregado', "{$document->name} · {$document->course->name}", $document->created_at));

        $certificates = Certificate::query()->latest()->limit(self::LIMIT)->get()
            ->map(fn (Certificate $certificate): array => self::entry('certificate', $certificate->id, 'Certificado autorizado', "{$certificate->student_name} · {$certificate->course_name}", $certificate->created_at));

        return array_values(
            collect([...$students, ...$courses, ...$documents, ...$certificates])->sortByDesc('occurredAt')->take(self::LIMIT)->all(),
        );
    }

    /**
     * @return array{id: string, type: string, title: string, description: string, occurredAt: string}
     */
    private static function entry(string $type, int $id, string $title, string $description, ?CarbonInterface $date): array
    {
        return [
            'id' => "{$type}-{$id}",
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'occurredAt' => $date?->setTimezone(Certificate::TIME_ZONE)->format('Y-m-d\TH:i:s') ?? '',
        ];
    }
}
