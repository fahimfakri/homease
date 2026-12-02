<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts Malaysian mobile numbers in local (01XXXXXXXX, 9-10 digits)
 * or international (601XXXXXXXXX, 11-12 digits) format and normalizes
 * them to digits with the 60 country code (e.g. 60123456789),
 * ready for wa.me links.
 */
class MalaysianMobilePhone implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! preg_match('/^1[0-9]{8,9}$/', self::toLocalDigits((string) $value))) {
            $fail('Please enter a valid Malaysian mobile number (e.g. 012-345 6789 or +60 12-345 6789).');
        }
    }

    /**
     * Normalize a number to its local form (01XXXXXXXX) regardless of
     * whether it was given with a country code or leading zero.
     */
    private static function toLocalDigits(string $value): string
    {
        $digits = preg_replace('/\D+/', '', $value);

        if (str_starts_with($digits, '60')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Normalize a validated number to digits with the 60 country code.
     */
    public static function normalize(string $value): string
    {
        return '60'.self::toLocalDigits($value);
    }
}
