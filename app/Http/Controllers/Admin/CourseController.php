<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCourseRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\DocumentResource;
use App\Models\Course;
use App\Models\Document;
use App\Models\User;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    private const COVER_DISK = 'public';

    /** Background of the courses without a photo, by category. */
    private const CATEGORY_TONES = [
        'Diseño' => 'blue',
        'Producción' => 'emerald',
        'Investigación' => 'indigo',
        'Marketing' => 'indigo',
        'Tecnología' => 'sky',
        'Gestión' => 'slate',
    ];

    /**
     * Show the course list.
     */
    public function index(): Response
    {
        $courses = Course::query()->withCount(['documents', 'students'])->orderBy('id')->get();

        return Inertia::render('admin/courses/Index', [
            'courses' => CourseResource::collection($courses)->resolve(),
            'categories' => $courses->pluck('category')->unique()->values(),
        ]);
    }

    /**
     * Show a course detail.
     */
    public function show(Course $course): Response
    {
        $students = User::query()->where('role', UserRole::Student)->orderBy('name');

        return Inertia::render('admin/courses/Show', [
            'course' => CourseResource::make($course->loadCount(['documents', 'students']))->resolve(),
            'documents' => DocumentResource::collection($course->documents()->with('course')->latest('updated_at')->latest('id')->get())->resolve(),
            'categories' => Course::query()->distinct()->orderBy('category')->pluck('category'),
            'documentCategories' => Document::CATEGORIES,
            'students' => $course->students()->orderBy('name')->get()->map->only(['id', 'name', 'email']),
            'availableStudents' => $students
                ->whereDoesntHave('courses', fn ($query) => $query->whereKey($course->id))
                ->get(['id', 'name', 'email']),
        ]);
    }

    /**
     * Create a course.
     */
    public function store(SaveCourseRequest $request): RedirectResponse
    {
        $course = new Course($request->courseAttributes());
        $course->slug = UniqueSlug::for(Course::class, $course->name, 'curso');
        $course->cover_tone = self::CATEGORY_TONES[$course->category] ?? 'amber';

        $this->saveWithCover($course, $request);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se creó el curso {$course->name}."]);

        return to_route('admin.courses.show', $course);
    }

    /**
     * Update a course. Its slug never changes, so links, photos and
     * certificate templates keep working when it is renamed.
     */
    public function update(SaveCourseRequest $request, Course $course): RedirectResponse
    {
        $this->saveWithCover($course->fill($request->courseAttributes()), $request);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se guardaron los cambios del curso.']);

        return to_route('admin.courses.show', $course);
    }

    /**
     * Save the course and delete the uploaded photo it no longer uses.
     */
    private function saveWithCover(Course $course, SaveCourseRequest $request): void
    {
        $previousPath = $course->cover_path;
        $cover = $request->file('cover');

        if ($cover instanceof UploadedFile) {
            $course->cover_path = $cover->store('courses', ['disk' => self::COVER_DISK]) ?: $previousPath;
        } elseif ($request->boolean('removeCover')) {
            $course->cover_path = null;
        }

        $course->save();

        if ($previousPath !== null && $previousPath !== $course->cover_path) {
            Storage::disk(self::COVER_DISK)->delete($previousPath);
        }
    }
}
