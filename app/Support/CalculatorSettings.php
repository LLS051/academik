<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Starting values of the calculators, editable by the super admin.
 */
class CalculatorSettings
{
    private const KEY = 'calculator';

    /** The margin is a share of the sale price. */
    private const DEFAULTS = [
        'defaultCurrency' => 'NIO',
        'exchangeRate' => 36.62,
        'defaultMarginPercentage' => 50,
    ];

    /**
     * @return array{defaultCurrency: string, exchangeRate: float, defaultMarginPercentage: int}
     */
    public function current(): array
    {
        $values = [...self::DEFAULTS, ...(Setting::query()->firstWhere('key', self::KEY)->value ?? [])];

        return [
            'defaultCurrency' => (string) $values['defaultCurrency'],
            'exchangeRate' => (float) $values['exchangeRate'],
            'defaultMarginPercentage' => (int) $values['defaultMarginPercentage'],
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function update(array $values): void
    {
        Setting::query()->updateOrCreate(['key' => self::KEY], ['value' => $values]);
    }
}
