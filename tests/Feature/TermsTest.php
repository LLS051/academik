<?php

use App\Models\Document;
use App\Models\User;
use App\Support\Terms;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function termsPayload(array $overrides = []): array
{
    return [
        'version' => Terms::VERSION,
        'acceptsTerms' => true,
        'acceptsPrivacy' => true,
        'acceptsReservations' => true,
        'sharesDataWithProviders' => false,
        'allowsImageUse' => false,
        'wantsPromotions' => true,
        ...$overrides,
    ];
}

test('a student who has not accepted the terms sees them on the home page', function () {
    $this->actingAs(User::factory()->withoutAcceptedTerms()->create())
        ->get(route('student.dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('pendingTerms.version', Terms::VERSION)
            ->where('pendingTerms.html', fn (string $html) => str_contains($html, '21. Aceptación de los términos y condiciones')),
        );
});

test('a student cannot do anything else before accepting', function (string $method, string $routeName, bool $needsDocument = false) {
    $parameters = $needsDocument ? [Document::factory()->create()] : [];

    $this->actingAs(User::factory()->withoutAcceptedTerms()->create())
        ->call($method, route($routeName, $parameters))
        ->assertRedirect(route('student.dashboard'));
})->with([
    'courses' => ['GET', 'student.courses.index'],
    'library' => ['GET', 'student.documentation'],
    'certificates' => ['GET', 'student.certificates'],
    'calculator' => ['GET', 'student.calculator'],
    'account settings' => ['GET', 'profile.edit'],
    'updating the account' => ['PATCH', 'profile.update'],
    'optional authorizations' => ['PATCH', 'student.terms.update'],
    'document file' => ['GET', 'documents.file', true],
]);

test('accepting the terms opens the portal and records the answers', function () {
    $student = User::factory()->withoutAcceptedTerms()->create();

    $this->actingAs($student)->post(route('student.terms.store'), termsPayload())->assertRedirect(route('student.dashboard'));

    $acceptance = $student->termsAcceptances()->sole();
    expect($acceptance->version)->toBe(Terms::VERSION)
        ->and($acceptance->wants_promotions)->toBeTrue()
        ->and($acceptance->allows_image_use)->toBeFalse();

    $this->get(route('student.courses.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('pendingTerms', null));
});

test('every mandatory box is required', function (string $field) {
    $student = User::factory()->withoutAcceptedTerms()->create();

    $this->actingAs($student)
        ->post(route('student.terms.store'), termsPayload([$field => false]))
        ->assertSessionHasErrors($field);

    expect($student->termsAcceptances()->count())->toBe(0);
})->with(['acceptsTerms', 'acceptsPrivacy', 'acceptsReservations']);

test('a new version of the terms has to be accepted again', function () {
    $student = User::factory()->create();
    $student->termsAcceptances()->update(['version' => '2020-01-01']);

    $this->actingAs($student)->get(route('student.courses.index'))->assertRedirect(route('student.dashboard'));
});

test('a student who does not accept can sign out', function () {
    $this->actingAs(User::factory()->withoutAcceptedTerms()->create())->post(route('logout'));

    $this->assertGuest();
});

test('a student changes the optional authorizations later', function () {
    $student = User::factory()->create();

    $this->actingAs($student)->patch(route('student.terms.update'), [
        'sharesDataWithProviders' => true,
        'allowsImageUse' => true,
        'wantsPromotions' => false,
    ])->assertRedirect(route('student.terms.show'));

    $acceptance = $student->termsAcceptances()->sole();
    expect($acceptance->shares_data_with_providers)->toBeTrue()->and($acceptance->allows_image_use)->toBeTrue();
});

test('staff are not asked to accept the student terms', function () {
    $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))->assertOk();
});
