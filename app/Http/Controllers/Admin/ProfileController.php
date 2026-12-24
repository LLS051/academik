<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the administrator's profile.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('admin/Profile', ['phone' => $request->user()->phone]);
    }
}
