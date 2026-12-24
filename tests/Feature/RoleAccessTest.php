<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are sent to the login screen', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with(['admin.dashboard', 'admin.users.index', 'student.dashboard', 'student.courses.index']);

test('students can not open the admin panel', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.users.index'))
        ->assertRedirect(route('student.dashboard'));
});

test('administrators can not open the student portal', function (string $roleState) {
    $this->actingAs(User::factory()->{$roleState}()->create())
        ->get(route('student.courses.index'))
        ->assertRedirect(route('admin.dashboard'));
})->with(['admin', 'superAdmin']);

test('super administrators can open the admin panel', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk();
});

test('users with an unverified email can not open their area', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('student.dashboard'))
        ->assertRedirect(route('verification.notice'));
});

test('pages share the signed in user and their role', function () {
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user.name', $user->name)
            ->where('auth.user.role', 'admin')
            ->where('auth.roleLabel', 'Administrador')
            ->missing('auth.user.password'),
        );
});

test('the role can not be mass assigned', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'role' => 'super-admin',
    ])->assertSessionHasNoErrors();

    expect($user->refresh()->role->value)->toBe('student');
});
