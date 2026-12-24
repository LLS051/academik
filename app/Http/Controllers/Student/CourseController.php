<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\DocumentResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public const LAST_COURSE_SESSION_KEY = 'student.last_course';

    /**
     * Show the student's courses.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('student/courses/Index', [
            'courses' => CourseResource::collection($request->user()->availableCourses()->withCount(['publishedDocuments' => fn (Builder $query) => $query->where('is_sample', $request->user()->is_demo)])->get())->resolve(),
        ]);
    }

    /**
     * Show a course the student is enrolled in.
     */
    public function show(Request $request, string $course): Response
    {
        $courseData = $request->user()->availableCourses()->withCount(['publishedDocuments' => fn (Builder $query) => $query->where('is_sample', $request->user()->is_demo)])->where('slug', $course)->firstOrFail();

        $request->session()->put(self::LAST_COURSE_SESSION_KEY, $course);

        return Inertia::render('student/courses/Show', [
            'course' => CourseResource::make($courseData)->resolve(),
            'documents' => DocumentResource::collection($courseData->documents()->visibleTo($request->user())->with('course')->orderBy('id')->get())->resolve(),
        ]);
    }
}
