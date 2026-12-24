<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveMaterialRequest;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use App\Models\Provider;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    /**
     * Show the materials catalog.
     */
    public function index(): Response
    {
        $materials = Material::query()->with('provider')->orderBy('name')->get();

        return Inertia::render('admin/materials/Index', [
            'materials' => MaterialResource::collection($materials)->resolve(),
            'providers' => (object) Provider::query()->orderBy('name')->pluck('name', 'slug')->all(),
            'categories' => $materials->pluck('category')->unique()->sort()->values(),
        ]);
    }

    /**
     * Add a material to the catalog.
     */
    public function store(SaveMaterialRequest $request): RedirectResponse
    {
        $material = Material::query()->create($request->materialAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se agregó {$material->name}."]);

        return back();
    }

    /**
     * Update a material.
     */
    public function update(SaveMaterialRequest $request, Material $material): RedirectResponse
    {
        $material->update($request->materialAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se actualizó {$material->name}."]);

        return back();
    }

    /**
     * Delete a material.
     */
    public function destroy(Material $material): RedirectResponse
    {
        $material->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se eliminó {$material->name}."]);

        return back();
    }
}
