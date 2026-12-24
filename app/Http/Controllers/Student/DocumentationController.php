<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentationController extends Controller
{
    /**
     * Show the published documents of the student's courses.
     */
    public function __invoke(Request $request): Response
    {
        $courses = $request->user()->availableCourses()->get();

        $documents = Document::query()
            ->with('course')
            ->whereIn('course_id', $courses->modelKeys())
            ->visibleTo($request->user())
            ->latest('updated_at')
            ->latest('id')
            ->get();

        return Inertia::render('student/Documentation', [
            'documents' => DocumentResource::collection($documents)->resolve(),
            'categories' => Document::CATEGORIES,
            'courses' => $courses->pluck('name', 'slug'),
        ]);
    }
}
