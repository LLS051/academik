<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Nicaraguan identity card number: 13 digits and a letter.
 */
class NationalId
{
    public const PATTERN = '/^\d{13}[A-Z]$/';

    /**
     * Remove separators, so the same card is always stored the same way.
     */
    public static function normalize(mixed $number): mixed
    {
        return is_string($number) ? Str::upper((string) preg_replace('/[\s-]/', '', $number)) : $number;
    }

    /**
     * Format it as printed on the card, for example 001-010190-0001A.
     */
    public static function format(?string $number): ?string
    {
        return $number === null ? null : (string) preg_replace('/^(\d{3})(\d{6})(\d{4}[A-Z])$/', '$1-$2-$3', $number);
    }
}
