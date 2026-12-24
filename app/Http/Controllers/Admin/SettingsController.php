<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LoginFont;
use App\Http\Controllers\Controller;
use App\Support\CalculatorSettings;
use App\Support\LoginAppearance;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    /**
     * Show the platform settings.
     */
    public function __invoke(LoginAppearance $loginAppearance, CalculatorSettings $calculatorSettings): Response
    {
        return Inertia::render('admin/Settings', [
            'calculator' => $calculatorSettings->current(),
            'loginAppearance' => $loginAppearance->current(),
            'loginFonts' => array_column(LoginFont::cases(), 'value'),
        ]);
    }
}
