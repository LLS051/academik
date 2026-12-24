<?php

use App\Models\User;
use App\Support\LoginAppearance;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function loginAppearanceData(array $overrides = []): array
{
    return [
        'headline' => 'Tu taller empieza aquí.',
        'highlight' => 'Hacelo crecer.',
        'description' => 'Aprendé con nosotros.',
        'font' => 'Lora',
        'descriptionFont' => 'Manrope',
        'headlineColor' => '#FFFFFF',
        'highlightColor' => '#FFCC00',
        ...$overrides,
    ];
}

test('the login screen shows the default cover until it is customized', function () {
    $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
        ->where('loginCover.headline', 'Aprendé a crear.')
        ->where('loginCover.font', 'Playfair Display')
        ->where('loginCover.descriptionFont', 'Manrope')
        ->where('loginCover.imageUrl', '/images/brand/portada-colibri-academy.webp')
        ->where('loginCover.hasCustomImage', false),
    );
});

test('a super administrator can change the texts and image of the cover', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->post(route('admin.settings.login.update'), loginAppearanceData([
            'image' => UploadedFile::fake()->image('portada.jpg', 1300, 1450),
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.settings'));

    $files = Storage::disk('public')->files('login');
    expect($files)->toHaveCount(1);

    auth()->logout();

    $this->get(route('login'))->assertInertia(fn (Assert $page) => $page
        ->where('loginCover.headline', 'Tu taller empieza aquí.')
        ->where('loginCover.font', 'Lora')
        ->where('loginCover.imageUrl', '/storage/'.$files[0]),
    );
});

test('saving only the texts keeps the image', function () {
    $this->actingAs(User::factory()->superAdmin()->create());
    $this->post(route('admin.settings.login.update'), loginAppearanceData(['image' => UploadedFile::fake()->image('a.png')]));
    $imageUrl = app(LoginAppearance::class)->current()['imageUrl'];

    $this->post(route('admin.settings.login.update'), loginAppearanceData(['highlight' => null]));

    expect(app(LoginAppearance::class)->current())
        ->imageUrl->toBe($imageUrl)
        ->highlight->toBeNull();
});

test('replacing or restoring the image deletes the previous file', function () {
    $this->actingAs(User::factory()->superAdmin()->create());
    $this->post(route('admin.settings.login.update'), loginAppearanceData(['image' => UploadedFile::fake()->image('a.png')]));
    $firstFile = Storage::disk('public')->files('login')[0];

    $this->post(route('admin.settings.login.update'), loginAppearanceData(['image' => UploadedFile::fake()->image('b.png')]));
    Storage::disk('public')->assertMissing($firstFile);
    expect(Storage::disk('public')->files('login'))->toHaveCount(1);

    $this->post(route('admin.settings.login.update'), loginAppearanceData(['restoreImage' => true]));
    expect(Storage::disk('public')->files('login'))->toBeEmpty()
        ->and(app(LoginAppearance::class)->current()['hasCustomImage'])->toBeFalse();
});

test('invalid cover data is rejected', function (string $field, mixed $value) {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->post(route('admin.settings.login.update'), loginAppearanceData([$field => value($value)]))
        ->assertSessionHasErrors($field);
})->with([
    'missing headline' => ['headline', ''],
    'unknown font' => ['font', 'Comic Sans'],
    'unknown description font' => ['descriptionFont', 'Comic Sans'],
    'invalid color' => ['headlineColor', 'red;'],
    'whatsapp with letters' => ['helpWhatsapp', 'llámame'],
    'too short whatsapp' => ['helpWhatsapp', '12345'],
    'svg image' => ['image', fn () => UploadedFile::fake()->create('portada.svg', 10, 'image/svg+xml')],
    'too large image' => ['image', fn () => UploadedFile::fake()->image('portada.jpg')->size(6000)],
]);

test('the help whatsapp is empty by default and can be configured', function (?string $number, ?string $stored) {
    expect(app(LoginAppearance::class)->current()['helpWhatsapp'])->toBeNull();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->post(route('admin.settings.login.update'), loginAppearanceData(['helpWhatsapp' => $number]))
        ->assertSessionHasNoErrors();

    expect(app(LoginAppearance::class)->current()['helpWhatsapp'])->toBe($stored);
})->with([
    'local number' => ['8888-7777', '50588887777'],
    'international number' => ['+505 8888 7777', '50588887777'],
    'empty' => ['', null],
]);

test('the student portal shares the help whatsapp', function () {
    app(LoginAppearance::class)->update(loginAppearanceData(['helpWhatsapp' => '50588887777']), null, false);

    $this->actingAs(User::factory()->create())
        ->get(route('student.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('helpWhatsapp', '50588887777'));
});

test('other roles can not change the cover', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => $role]))
        ->post(route('admin.settings.login.update'), loginAppearanceData())
        ->assertRedirect();

    expect(app(LoginAppearance::class)->current()['headline'])->toBe('Aprendé a crear.');
})->with(['admin', 'student']);
