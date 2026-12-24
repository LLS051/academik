<?php

namespace App\Http\Controllers\Settings;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Open the profile of the user's area.
     */
    public function edit(Request $request): RedirectResponse
    {
        return to_route($request->user()->role === UserRole::Student ? 'student.profile' : 'admin.profile');
    }

    /**
     * Update the user's own data. Accounts are created by the academy, so a
     * new email does not have to be verified.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->forceFill($request->validated())->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Se guardaron tus datos.']);

        return to_route('profile.edit');
    }
}
