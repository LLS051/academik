<?php

use App\Enums\DemoExperience;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DemoUserSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['demo.quick_access' => true, 'demo.password' => 'demo-secret']);
});

test('anyone enters the demo as the student', function () {
    $this->seed(DemoUserSeeder::class);

    $this->post(route('demo.enter', 'student'))->assertRedirect(route('student.dashboard'));

    $this->assertAuthenticatedAs(User::firstWhere('email', DemoExperience::Student->profile()['email']));
    $this->get(route('student.dashboard'))->assertOk();
});

test('the staff accounts cannot be entered without a password', function (string $experience) {
    $this->seed(DemoUserSeeder::class);

    $this->post(route('demo.enter', $experience))->assertNotFound();

    $this->assertGuest();
})->with(['super-admin', 'admin']);

test('quick access is not found while it is disabled', function () {
    config(['demo.quick_access' => false]);
    $this->seed(DemoUserSeeder::class);

    $this->post(route('demo.enter', 'student'))->assertNotFound();

    $this->assertGuest();
});

test('the login screen knows whether quick access is available', function (bool $enabled) {
    config(['demo.quick_access' => $enabled]);

    $this->get(route('login'))
        ->assertInertia(fn (Assert $page) => $page->where('demoQuickAccess', $enabled));
})->with([true, false]);

test('an unknown demo experience is not found', function () {
    $this->post(route('demo.enter', 'teacher'))->assertNotFound();

    $this->assertGuest();
});

test('quick access reports missing demo accounts', function () {
    $this->from(route('login'))
        ->post(route('demo.enter', 'student'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('demo');

    $this->assertGuest();
});

test('demo accounts can sign in with the configured password', function () {
    $this->seed(DemoUserSeeder::class);
    $this->seed(DemoUserSeeder::class);

    $this->post(route('login.store'), [
        'email' => DemoExperience::Student->profile()['email'],
        'password' => 'demo-secret',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    expect(User::count())->toBe(3);
});

test('outside development only the demo student is created, without a known password', function () {
    app()->detectEnvironment(fn (): string => 'production');
    (new DemoUserSeeder)->run();

    $student = User::query()->sole();
    expect($student->is_demo)->toBeTrue()->and(Hash::check('demo-secret', $student->password))->toBeFalse();
});

test('the sample super admin signs in with the seeded password and keeps a changed one', function () {
    $this->seed(AdminSeeder::class);
    $this->post(route('login.store'), ['email' => 'garymejia@colibrini.com', 'password' => 'password']);

    $this->get(route('admin.dashboard'))->assertOk();

    $admin = User::query()->sole();
    $admin->update(['password' => 'otra-clave']);
    $this->seed(AdminSeeder::class);

    expect($admin->refresh()->role)->toBe(UserRole::SuperAdmin)
        ->and(Hash::check('otra-clave', $admin->password))->toBeTrue();
});

test('the sample super admin is not created where the demo is disabled', function () {
    config(['demo.quick_access' => false]);

    $this->seed(AdminSeeder::class);

    expect(User::query()->count())->toBe(0);
});
