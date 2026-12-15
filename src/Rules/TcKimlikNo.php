<?php

declare(strict_types=1);

namespace Epigra\Rules;

use Closure;
use Epigra\TcKimlik;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Lang;

class TcKimlikNo implements ValidationRule
{
    /**
     * The message used when the application has no "validation.tckimlik" translation.
     */
    public const MESSAGE = 'Belirtilen T.C. Kimlik Numarası doğrulanamadı.';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (TcKimlik::verify($value)) {
            return;
        }

        $fail(Lang::has('validation.tckimlik') ? 'validation.tckimlik' : self::MESSAGE)->translate();
    }
}
