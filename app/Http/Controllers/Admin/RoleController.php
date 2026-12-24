<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Demo\DemoRoles;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    /**
     * Show the roles and permissions overview.
     */
    public function index(): Response
    {
        $usersPerRole = User::query()->toBase()->selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');

        return Inertia::render('admin/roles/Index', [
            'roles' => array_map(fn (array $role): array => [
                ...$role,
                'usersCount' => (int) ($usersPerRole[$role['key'] === 'user' ? UserRole::Student->value : $role['key']] ?? 0),
            ], DemoRoles::all()),
            'modules' => DemoRoles::modules(),
        ]);
    }
}
