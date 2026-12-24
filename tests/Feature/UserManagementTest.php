<?php

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\User;
use App\Support\AccessLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->course = Course::factory()->create();
    $this->admin = User::factory()->admin()->create();
    $this->superAdmin = User::factory()->superAdmin()->create();
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function userPayload(array $overrides = []): array
{
    return [
        'name' => 'Ana Lucía Núñez Pérez',
        'nationalId' => '001-010190-0001a',
        'email' => 'Ana@Example.com',
        'phone' => '8888 8888',
        'role' => 'student',
        'isActive' => true,
        'courses' => [],
        ...$overrides,
    ];
}

test('an admin registers a student with their identity card and courses', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.users.store'), userPayload(['courses' => [$this->course->slug]]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    $student = User::query()->where('email', 'ana@example.com')->sole();

    expect($student->national_id)->toBe('0010101900001A')
        ->and($student->phone)->toBe('50588888888')
        ->and($student->role)->toBe(UserRole::Student)
        ->and($student->hasVerifiedEmail())->toBeTrue()
        ->and($student->courses()->pluck('slug')->all())->toBe([$this->course->slug]);
});

test('invalid data is rejected', function (string $field, mixed $value) {
    User::factory()->create(['email' => 'usado@example.com'])->forceFill(['national_id' => '0010101900002B'])->save();

    $this->actingAs($this->admin)
        ->post(route('admin.users.store'), userPayload([$field => $value]))
        ->assertSessionHasErrors($field);
})->with([
    'missing identity card' => ['nationalId', ''],
    'incomplete identity card' => ['nationalId', '001-0101'],
    'repeated identity card' => ['nationalId', '001-010190-0002B'],
    'repeated email' => ['email', 'USADO@example.com'],
    'invalid phone' => ['phone', 'abc'],
    'missing name' => ['name', ''],
]);

test('editing a student keeps the progress of the remaining courses', function () {
    $removed = Course::factory()->create();
    $student = User::factory()->hasAttached($this->course, ['progress' => 70])->hasAttached($removed)->create();

    $this->actingAs($this->admin)
        ->put(route('admin.users.update', $student), userPayload(['courses' => [$this->course->slug]]))
        ->assertSessionHasNoErrors();

    expect($student->refresh()->name)->toBe('Ana Lucía Núñez Pérez')
        ->and($student->courses()->sole()->getRelation('pivot')->progress)->toBe(70);
});

test('an admin cannot create or change staff accounts', function () {
    $this->actingAs($this->admin);

    $this->post(route('admin.users.store'), userPayload(['role' => 'super-admin']))->assertSessionHasErrors('role');
    $this->put(route('admin.users.update', $this->superAdmin), userPayload())->assertForbidden();
    $this->post(route('admin.users.access-link', $this->superAdmin))->assertForbidden();

    $student = User::factory()->create();
    $this->put(route('admin.users.update', $student), userPayload(['role' => 'admin']))->assertSessionHasErrors('role');

    expect($student->refresh()->role)->toBe(UserRole::Student);
});

test('a student cannot manage accounts', function () {
    $student = User::factory()->create();

    $this->actingAs($student)->post(route('admin.users.store'), userPayload());
    $this->put(route('admin.users.update', $student), userPayload(['role' => 'super-admin']));

    expect(User::query()->where('email', 'ana@example.com')->exists())->toBeFalse()
        ->and($student->refresh()->role)->toBe(UserRole::Student);
});

test('the super admin creates staff without an identity card', function () {
    $this->actingAs($this->superAdmin)
        ->post(route('admin.users.store'), userPayload(['role' => 'admin', 'nationalId' => '']))
        ->assertSessionHasNoErrors();

    expect(User::query()->where('email', 'ana@example.com')->sole()->role)->toBe(UserRole::Admin);
});

test('the super admin cannot demote or deactivate themselves', function () {
    $this->actingAs($this->superAdmin)
        ->put(route('admin.users.update', $this->superAdmin), userPayload(['role' => 'student', 'isActive' => false]));

    expect($this->superAdmin->refresh()->role)->toBe(UserRole::SuperAdmin)
        ->and($this->superAdmin->deactivated_at)->toBeNull();
});

test('a deactivated account loses its session and cannot sign in', function () {
    $student = User::factory()->create();
    $this->actingAs($this->admin)->put(route('admin.users.update', $student), userPayload(['isActive' => false]));

    $this->actingAs($student->refresh())->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();

    $this->post(route('login.store'), ['email' => $student->email, 'password' => 'password']);
    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('identity cards of staff are only shown to the super admin', function () {
    $this->superAdmin->forceFill(['national_id' => '0010101900003C'])->save();
    $findSuperAdmin = fn ($users): array => collect($users)->firstWhere('id', $this->superAdmin->id);

    $this->actingAs($this->admin)->get(route('admin.users.index'))
        ->assertInertia(fn (Assert $page) => $page->where('users', fn ($users) => $findSuperAdmin($users)['nationalId'] === null));

    $this->actingAs($this->superAdmin)->get(route('admin.users.index'))
        ->assertInertia(fn (Assert $page) => $page->where('users', fn ($users) => $findSuperAdmin($users)['nationalId'] === '001-010190-0003C'));
});

test('the access link lets the owner choose a password only once', function () {
    $student = User::factory()->create();
    $link = AccessLink::for($student);

    $resetUrl = $this->get($link)->assertRedirectContains('/reset-password/')->headers->get('Location');
    $token = basename((string) parse_url($resetUrl, PHP_URL_PATH));

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $student->email,
        'password' => 'Nueva-clave-2026!',
        'password_confirmation' => 'Nueva-clave-2026!',
    ])->assertSessionHasNoErrors();

    expect(Hash::check('Nueva-clave-2026!', $student->refresh()->password))->toBeTrue();
    $this->get($link)->assertRedirect(route('login'));
});

test('altered or expired access links do not work', function () {
    $student = User::factory()->create();
    $link = AccessLink::for($student);

    $this->get(str_replace("/access/{$student->id}", "/access/{$this->superAdmin->id}", $link))->assertRedirect(route('login'));

    $this->travel(AccessLink::DAYS + 1)->days();
    $this->get($link)->assertRedirect(route('login'));
});

test('a student updates only their phone', function () {
    $student = User::factory()->create(['name' => 'Ana Núñez']);

    $this->actingAs($student)
        ->patch(route('student.profile.update'), ['phone' => '7777 7777', 'name' => 'Otro', 'role' => 'admin'])
        ->assertRedirect(route('student.profile'));

    expect($student->refresh()->phone)->toBe('50577777777')
        ->and($student->name)->toBe('Ana Núñez')
        ->and($student->role)->toBe(UserRole::Student);
});

test('the registration date uses the time zone of Nicaragua', function () {
    $student = User::factory()->create(['created_at' => '2026-12-24 04:00:00']);

    $this->actingAs($student)
        ->get(route('student.profile'))
        ->assertInertia(fn (Assert $page) => $page->where('profile.registeredAt', '2026-12-23'));
});

test('changing the password signs out the other devices', function () {
    $student = User::factory()->create();
    $this->post(route('login.store'), ['email' => $student->email, 'password' => 'password']);
    $this->get(route('student.dashboard'))->assertOk();

    User::query()->findOrFail($student->id)->update(['password' => 'Nueva-clave-2026!']);
    Auth::forgetGuards();

    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
});

test('a super admin is created from the console with an access link', function () {
    $this->artisan('academy:create-super-admin', ['name' => 'Ana Núñez', 'email' => 'Ana@Example.com'])
        ->expectsOutputToContain('/access/')
        ->assertSuccessful();
    $this->artisan('academy:create-super-admin', ['name' => 'Ana Núñez', 'email' => 'ana@example.com'])->assertFailed();

    expect(User::query()->where('email', 'ana@example.com')->sole()->role)->toBe(UserRole::SuperAdmin);
});
