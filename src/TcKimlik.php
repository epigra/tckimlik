<?php

declare(strict_types=1);

namespace Epigra;

class TcKimlik
{
    /**
     * Check a T.C. Kimlik Numarası against the official checksum algorithm.
     *
     * Accepts the number as a string or an integer, or an array that holds it
     * under the "tcno" key or as its first element. Any other input is invalid.
     */
    public static function verify(mixed $input): bool
    {
        if (is_array($input)) {
            $input = array_key_exists('tcno', $input) ? $input['tcno'] : reset($input);
        }

        if (is_int($input)) {
            $input = (string) $input;
        }

        if (!is_string($input) || !preg_match('/\A[1-9][0-9]{9}[02468]\z/', $input)) {
            return false;
        }

        $digits = array_map('intval', str_split($input));

        $odd = $digits[0] + $digits[2] + $digits[4] + $digits[6] + $digits[8];
        $even = $digits[1] + $digits[3] + $digits[5] + $digits[7];

        // PHP's % keeps the sign of the dividend, so bring a negative result into 0-9.
        $tenth = (($odd * 7 - $even) % 10 + 10) % 10;
        $eleventh = ($odd + $even + $tenth) % 10;

        return $digits[9] === $tenth && $digits[10] === $eleventh;
    }
}
