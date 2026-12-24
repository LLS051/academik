<?php

namespace App\Http\Controllers\Student;

use App\Enums\CertificateStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the student's home page.
     */
    public function __invoke(Request $request): Response
    {
        $courses = $request->user()->availableCourses()->withCount(['publishedDocuments' => fn (Builder $query) => $query->where('is_sample', $request->user()->is_demo)])->get();
        $cards = collect(CourseResource::collection($courses)->resolve());
        $lastOpenedSlug = $request->session()->get(CourseController::LAST_COURSE_SESSION_KEY);

        return Inertia::render('student/Dashboard', [
            'courses' => $cards,
            'continueCourse' => $cards->firstWhere('slug', $lastOpenedSlug)
                ?? $cards->first(),
            'certificatesCount' => $request->user()->certificates()->where('status', CertificateStatus::Issued)->count(),
        ]);
    }
}
