<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProviderResource;
use App\Models\Provider;
use Inertia\Inertia;
use Inertia\Response;

class ProviderController extends Controller
{
    /**
     * Show the provider directory.
     */
    public function __invoke(): Response
    {
        $providers = Provider::query()->withCount('materials')->orderBy('name')->get();

        return Inertia::render('student/Providers', [
            'providers' => ProviderResource::collection($providers)->resolve(),
            'categories' => $providers->pluck('category')->unique()->sort()->values(),
        ]);
    }
}
