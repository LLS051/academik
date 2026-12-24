<?php

namespace Database\Seeders;

use App\Enums\DemoExperience;
use App\Models\Course;
use App\Models\User;
use App\Support\Demo\DemoCourses;
use App\Support\Demo\DemoDocuments;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Create the base courses, their sample documents and the enrollments of
     * the demo student. Existing courses are left untouched, so it is safe to
     * run repeatedly.
     */
    public function run(): void
    {
        $student = User::query()->firstWhere('email', DemoExperience::Student->profile()['email']);
        $documents = collect(DemoDocuments::records())->groupBy('courseSlug');

        foreach (DemoCourses::records() as $record) {
            $course = Course::query()->firstOrCreate(['slug' => $record['slug']], [
                'name' => $record['name'],
                'certificate_name' => $record['certificateName'] ?? null,
                'description' => $record['description'],
                'category' => $record['category'],
                'status' => $record['status'],
                'duration_hours' => $record['durationHours'],
                'instructor' => $record['instructor'],
                'cover_tone' => $record['coverTone'],
            ]);

            if (! $course->wasRecentlyCreated) {
                continue;
            }

            foreach ($documents->get($course->slug, []) as $document) {
                $course->documents()->make([
                    'name' => $document['name'],
                    'category' => $document['category'],
                    'status' => $document['status'],
                    'file_type' => $document['fileType'],
                    'size_bytes' => $document['sizeBytes'],
                ])->forceFill(['updated_at' => $document['updatedAt'], 'is_sample' => true])->save();
            }

            $student?->courses()->attach($course, [
                'progress' => DemoCourses::STUDENT_PROGRESS[$course->slug],
                'current_lesson' => DemoCourses::STUDENT_LESSONS[$course->slug] ?? null,
            ]);
        }
    }
}
