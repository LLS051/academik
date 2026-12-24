<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function calculatorSettings(array $overrides = []): array
{
    return ['defaultCurrency' => 'USD', 'exchangeRate' => '36.9', 'defaultMarginPercentage' => '40', ...$overrides];
}

test('the values set by the super admin reach the students', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->put(route('admin.settings.calculator.update'), calculatorSettings())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.settings'));

    $this->actingAs(User::factory()->create())->get(route('student.calculator'))
        ->assertInertia(fn (Assert $page) => $page->where('settings', [
            'defaultCurrency' => 'USD',
            'exchangeRate' => 36.9,
            'defaultMarginPercentage' => 40,
        ]));
});

test('invalid values are rejected', function (string $field, string $value) {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->put(route('admin.settings.calculator.update'), calculatorSettings([$field => $value]))
        ->assertSessionHasErrors($field);
})->with([
    'no exchange rate' => ['exchangeRate', '0'],
    'all profit' => ['defaultMarginPercentage', '100'],
    'unknown currency' => ['defaultCurrency', 'EUR'],
]);

test('admins cannot change the calculator', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.settings.calculator.update'), calculatorSettings());

    $this->get(route('admin.calculator'))->assertInertia(fn (Assert $page) => $page->where('settings.exchangeRate', 36.62));
});
