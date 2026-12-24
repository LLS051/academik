<?php

use App\Enums\UserRole;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users are sent to the dashboard of their role', function (UserRole $role, string $dashboardRoute) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route($dashboardRoute));
})->with([
    'super admin' => [UserRole::SuperAdmin, 'admin.dashboard'],
    'admin' => [UserRole::Admin, 'admin.dashboard'],
    'student' => [UserRole::Student, 'student.dashboard'],
]);
