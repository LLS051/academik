<?php

namespace App\Support;

class PhoneNumber
{
    /**
     * Reduce a phone number to the international digits used by wa.me links.
     * Local numbers of 8 digits are assumed to be from Nicaragua. Anything that
     * does not look like a phone number is returned as is, to be validated.
     */
    public static function normalize(mixed $number): mixed
    {
        if (! is_string($number) || preg_match('/^[\d\s()+.-]+$/', $number) !== 1) {
            return $number;
        }

        $digits = ltrim((string) preg_replace('/\D/', '', $number), '0');

        return strlen($digits) === 8 ? '505'.$digits : $digits;
    }
}
