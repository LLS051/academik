<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Course;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Support\AccessLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Show the user management table.
     */
    public function index(Request $request): Response
    {
        $toOption = fn (UserRole $role): array => ['key' => $role->value, 'name' => $role->label()];

        return Inertia::render('admin/users/Index', [
            'users' => UserResource::collection(User::query()->with('courses:id,slug')->latest()->latest('id')->get())->resolve(),
            'roles' => array_map($toOption, UserRole::cases()),
            'manageableRoles' => array_map($toOption, UserPolicy::manageableRoles($request->user())),
            'courses' => Course::query()->orderBy('id')->pluck('name', 'slug'),
        ]);
    }

    /**
     * Create an account and the link for its owner to choose a password.
     */
    public function store(SaveUserRequest $request): RedirectResponse
    {
        $user = new User;
        $user->forceFill(['password' => Str::random(40), 'email_verified_at' => now()]);

        $this->save($user, $request);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se creó la cuenta de {$user->name}."]);
        Inertia::flash('accessLink', ['name' => $user->name, 'phone' => $user->phone, 'url' => AccessLink::for($user)]);

        return to_route('admin.users.index');
    }

    /**
     * Update an account. Nobody can change their own role or deactivate
     * themselves, so there is always someone in charge.
     */
    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        $this->save($user, $request);

        Inertia::flash('toast', ['type' => 'success', 'message' => "Se actualizó la cuenta de {$user->name}."]);

        return to_route('admin.users.index');
    }

    private function save(User $user, SaveUserRequest $request): void
    {
        DB::transaction(function () use ($user, $request): void {
            $user->forceFill([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'national_id' => $request->validated('nationalId'),
                'phone' => $request->validated('phone'),
            ]);

            if ($request->user()->isNot($user)) {
                $user->forceFill([
                    'role' => $request->validated('role'),
                    'deactivated_at' => $request->boolean('isActive') ? null : ($user->deactivated_at ?? now()),
                ]);
            }

            $user->save();

            if ($user->role === UserRole::Student) {
                $user->courses()->sync(Course::query()->whereIn('slug', $request->validated('courses'))->pluck('id'));
            }
        });
    }
}
