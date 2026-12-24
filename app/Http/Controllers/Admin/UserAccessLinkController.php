<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AccessLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class UserAccessLinkController extends Controller
{
    /**
     * Create a link for the user to choose a new password.
     */
    public function __invoke(User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        Inertia::flash('accessLink', ['name' => $user->name, 'phone' => $user->phone, 'url' => AccessLink::for($user)]);

        return to_route('admin.users.index');
    }
}
