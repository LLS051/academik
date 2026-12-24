<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    /**
     * Show the materials catalog.
     */
    public function __invoke(): Response
    {
        $materials = Material::query()->with('provider')->orderBy('name')->get();

        return Inertia::render('student/Materials', [
            'materials' => MaterialResource::collection($materials)->resolve(),
            'categories' => $materials->pluck('category')->unique()->sort()->values(),
        ]);
    }
}
