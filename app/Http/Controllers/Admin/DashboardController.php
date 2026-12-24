<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublicationStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\Document;
use App\Models\Material;
use App\Models\Provider;
use App\Models\User;
use App\Support\RecentActivity;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the administrative dashboard.
     */
    public function __invoke(): Response
    {
        $students = User::query()->where('role', UserRole::Student);
        $courses = Course::query()->withCount(['documents', 'students'])->orderBy('id')->get();

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'students' => $students->count(),
                'activeStudents' => $students->clone()->whereNull('deactivated_at')->count(),
                'courses' => $courses->count(),
                'publishedCourses' => $courses->where('status', PublicationStatus::Published)->count(),
                'documents' => Document::query()->count(),
                'publishedDocuments' => Document::query()->where('status', PublicationStatus::Published)->count(),
                'providers' => Provider::query()->count(),
                'materials' => Material::query()->count(),
            ],
            'activity' => RecentActivity::latest(),
            'courses' => CourseResource::collection($courses)->resolve(),
        ]);
    }
}
