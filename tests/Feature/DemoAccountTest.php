<?php

use App\Models\Course;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake(Document::DISK);
    $this->course = Course::factory()->create();
    $this->demo = User::factory()->hasAttached($this->course)->create(['is_demo' => true, 'phone' => '50588880000']);
    $this->real = Document::factory()->for($this->course)->withFile()->create(['name' => 'Guía real']);
    $this->sample = Document::factory()->for($this->course)->withFile()->create(['name' => 'Guía de muestra', 'is_sample' => true]);
});

test('the demo account is read-only', function (string $method, string $routeName, array $data) {
    $before = $this->demo->fresh();

    $this->actingAs($this->demo)
        ->from(route('student.dashboard'))
        ->call($method, route($routeName), $data)
        ->assertRedirect(route('student.dashboard'));

    $fields = ['name', 'phone', 'password', 'email', 'two_factor_secret'];
    expect($this->demo->fresh()->only($fields))->toBe($before->only($fields));
})->with([
    'phone' => ['PATCH', 'student.profile.update', ['phone' => '77777777']],
    'password' => ['PUT', 'user-password.update', ['current_password' => 'password', 'password' => 'Nueva-clave-2026!', 'password_confirmation' => 'Nueva-clave-2026!']],
    'account' => ['PATCH', 'profile.update', ['name' => 'Otro', 'email' => 'otro@example.com']],
    'two factor' => ['POST', 'two-factor.enable', []],
]);

test('the demo account can sign out', function () {
    $this->actingAs($this->demo)->post(route('logout'));

    $this->assertGuest();
});

test('the demo account only sees sample documents', function () {
    $this->actingAs($this->demo);

    $this->get(route('student.documentation'))
        ->assertInertia(fn (Assert $page) => $page->has('documents', 1)->where('documents.0.name', 'Guía de muestra'));
    $this->get(route('student.courses.show', $this->course))
        ->assertInertia(fn (Assert $page) => $page->has('documents', 1)->where('course.documentsCount', 1));
    $this->get(route('documents.file', $this->sample))->assertOk();
    $this->get(route('documents.file', $this->real))->assertNotFound();
});

test('real students never see sample documents', function () {
    $this->actingAs(User::factory()->hasAttached($this->course)->create());

    $this->get(route('student.documentation'))
        ->assertInertia(fn (Assert $page) => $page->has('documents', 1)->where('documents.0.name', 'Guía real'));
    $this->get(route('documents.file', $this->sample))->assertNotFound();
    $this->get(route('documents.file', $this->real))->assertOk();
});
