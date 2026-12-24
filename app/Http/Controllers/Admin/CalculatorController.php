<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CalculatorSettings;
use Inertia\Inertia;
use Inertia\Response;

class CalculatorController extends Controller
{
    /**
     * Show the product and DTF calculators.
     */
    public function __invoke(CalculatorSettings $settings): Response
    {
        return Inertia::render('admin/Calculator', [
            'settings' => $settings->current(),
        ]);
    }
}
