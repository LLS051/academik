<?php

use App\Models\Material;
use App\Models\Provider;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->provider = Provider::factory()->create(['name' => 'Textiles del Lago', 'slug' => 'textiles-del-lago']);
    $this->admin = User::factory()->admin()->create();
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function providerPayload(array $overrides = []): array
{
    return [
        'name' => 'Tazas y Más',
        'category' => 'Sublimación',
        'city' => 'León',
        'contactName' => '',
        'email' => '',
        'phone' => '+505 8888 8888',
        'website' => 'www.tazasymas.example',
        'description' => '',
        ...$overrides,
    ];
}

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function materialPayload(array $overrides = []): array
{
    return [
        'name' => 'Taza blanca 11 oz',
        'provider' => 'textiles-del-lago',
        'category' => 'Tazas',
        'unit' => 'unidad',
        'referencePrice' => '85.50',
        'availability' => 'in-stock',
        'description' => '',
        ...$overrides,
    ];
}

test('an admin adds, edits and deletes a provider', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.providers.store'), providerPayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.providers.show', 'tazas-y-mas'));

    $provider = Provider::query()->where('slug', 'tazas-y-mas')->sole();
    expect($provider->website)->toBe('https://www.tazasymas.example')->and($provider->email)->toBeNull();

    $this->put(route('admin.providers.update', $provider), providerPayload(['name' => 'Tazas León']))->assertSessionHasNoErrors();
    expect($provider->refresh()->name)->toBe('Tazas León')->and($provider->slug)->toBe('tazas-y-mas');

    $material = Material::factory()->for($provider)->create();
    $this->delete(route('admin.providers.destroy', $provider))->assertRedirect(route('admin.providers.index'));
    $this->assertModelMissing($provider);
    $this->assertModelMissing($material);
});

test('an admin adds, edits and deletes a material that students see', function () {
    $this->actingAs($this->admin)->post(route('admin.materials.store'), materialPayload())->assertSessionHasNoErrors();
    $material = $this->provider->materials()->sole();

    $this->put(route('admin.materials.update', $material), materialPayload(['referencePrice' => '90']))->assertSessionHasNoErrors();

    $this->actingAs(User::factory()->create())->get(route('student.materials'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('materials', 1)
            ->where('materials.0.name', 'Taza blanca 11 oz')
            ->where('materials.0.referencePrice', 90)
            ->where('materials.0.providerName', 'Textiles del Lago'),
        );

    $this->actingAs($this->admin)->delete(route('admin.materials.destroy', $material));
    $this->assertModelMissing($material);
});

test('invalid providers are rejected', function (string $field, string $value) {
    $this->actingAs($this->admin)
        ->post(route('admin.providers.store'), providerPayload([$field => $value]))
        ->assertSessionHasErrors($field);
})->with([
    'repeated name' => ['name', 'Textiles del Lago'],
    'invalid phone' => ['phone', 'llamar'],
    'unsafe website' => ['website', 'javascript://alert(1)'],
    'invalid email' => ['email', 'correo'],
]);

test('invalid materials are rejected', function (string $field, string $value) {
    $this->actingAs($this->admin)
        ->post(route('admin.materials.store'), materialPayload([$field => $value]))
        ->assertSessionHasErrors($field);
})->with([
    'unknown provider' => ['provider', 'otro'],
    'free' => ['referencePrice', '0'],
    'price that is not a number' => ['referencePrice', 'mucho'],
    'unknown availability' => ['availability', 'quizas'],
]);

test('students cannot change the catalog', function () {
    $material = Material::factory()->for($this->provider)->create();
    $this->actingAs(User::factory()->create());

    $this->post(route('admin.providers.store'), providerPayload());
    $this->post(route('admin.materials.store'), materialPayload());
    $this->delete(route('admin.materials.destroy', $material));
    $this->delete(route('admin.providers.destroy', $this->provider));

    expect(Provider::query()->count())->toBe(1)->and(Material::query()->count())->toBe(1);
});

test('the sample catalog is only added when there are no providers', function () {
    $this->seed(CatalogSeeder::class);
    expect(Provider::query()->count())->toBe(1);

    $this->provider->delete();
    $this->seed(CatalogSeeder::class);
    expect(Provider::query()->count())->toBe(10)->and(Material::query()->count())->toBe(20);
});
