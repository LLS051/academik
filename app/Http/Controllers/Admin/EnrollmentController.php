<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEnrollmentRequest;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class EnrollmentController extends Controller
{
    /**
     * Give a student access to a course and its documents.
     */
    public function store(StoreEnrollmentRequest $request, Course $course): RedirectResponse
    {
        $student = User::query()->findOrFail($request->integer('student'));

        $course->students()->syncWithoutDetaching([$student->id]);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$student->name} ya tiene acceso a {$course->name}."]);

        return to_route('admin.courses.show', $course);
    }

    /**
     * Remove a student's access to a course and its documents.
     */
    public function destroy(Course $course, User $student): RedirectResponse
    {
        $course->students()->detach($student);

        Inertia::flash('toast', ['type' => 'success', 'message' => "{$student->name} ya no tiene acceso a {$course->name}."]);

        return to_route('admin.courses.show', $course);
    }
}
