<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveProviderRequest;
use App\Http\Resources\MaterialResource;
use App\Http\Resources\ProviderResource;
use App\Models\Material;
use App\Models\Provider;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProviderController extends Controller
{
    /**
     * Show the provider directory.
     */
    public function index(): Response
    {
        $providers = Provider::query()->withCount('materials')->orderBy('name')->get();

        return Inertia::render('admin/providers/Index', [
            'providers' => ProviderResource::collection($providers)->resolve(),
            'categories' => $providers->pluck('category')->unique()->sort()->values(),
        ]);
    }

    /**
     * Show a provider detail.
     */
    public function show(Provider $provider): Response
    {
        return Inertia::render('admin/providers/Show', [
            'provider' => ProviderResource::make($provider->loadCount('materials'))->resolve(),
            'materials' => MaterialResource::collection($provider->materials()->with('provider')->orderBy('name')->get())->resolve(),
            'categories' => Provider::query()->distinct()->orderBy('category')->pluck('category'),
            'materialCategories' => Material::query()->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    /**
     * Add a provider to the directory.
     */
    public function store(SaveProviderRequest $request): RedirectResponse
    {
        $provider = new Provider($request->providerAttributes());
        $provider->slug = UniqueSlug::for(Provider::class, $provider->name, 'proveedor');
        $provider->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se agregó {$provider->name}."]);

        return to_route('admin.providers.show', $provider);
    }

    /**
     * Update a provider.
     */
    public function update(SaveProviderRequest $request, Provider $provider): RedirectResponse
    {
        $provider->update($request->providerAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se guardaron los cambios del proveedor.']);

        return to_route('admin.providers.show', $provider);
    }

    /**
     * Delete a provider and its materials.
     */
    public function destroy(Provider $provider): RedirectResponse
    {
        $provider->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se eliminó {$provider->name}."]);

        return to_route('admin.providers.index');
    }
}
