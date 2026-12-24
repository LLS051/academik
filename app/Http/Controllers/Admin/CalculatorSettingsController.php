<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCalculatorSettingsRequest;
use App\Support\CalculatorSettings;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class CalculatorSettingsController extends Controller
{
    /**
     * Update the starting values of the calculators.
     */
    public function update(UpdateCalculatorSettingsRequest $request, CalculatorSettings $settings): RedirectResponse
    {
        $settings->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se actualizó la calculadora.']);

        return to_route('admin.settings');
    }
}
