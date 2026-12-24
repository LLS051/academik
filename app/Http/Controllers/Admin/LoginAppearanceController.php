<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLoginAppearanceRequest;
use App\Support\LoginAppearance;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class LoginAppearanceController extends Controller
{
    /**
     * Update the cover shown on the login screen.
     */
    public function update(UpdateLoginAppearanceRequest $request, LoginAppearance $loginAppearance): RedirectResponse
    {
        $loginAppearance->update(
            $request->safe()->except(['image', 'restoreImage']),
            $request->file('image'),
            $request->boolean('restoreImage'),
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se actualizó la pantalla de inicio de sesión.']);

        return to_route('admin.settings');
    }
}
