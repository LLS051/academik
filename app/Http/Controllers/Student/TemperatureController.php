<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoTemperatures;
use Inertia\Inertia;
use Inertia\Response;

class TemperatureController extends Controller
{
    /**
     * Show the heat press temperature table.
     */
    public function __invoke(): Response
    {
        return Inertia::render('student/Temperatures', [
            'temperatures' => DemoTemperatures::all(),
        ]);
    }
}
