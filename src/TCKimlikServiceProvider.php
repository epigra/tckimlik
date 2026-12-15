<?php

declare(strict_types=1);

namespace Epigra;

use Epigra\Rules\TcKimlikNo;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class TCKimlikServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Validator::extend(
            'tckimlik',
            fn (string $attribute, mixed $value): bool => TcKimlik::verify($value),
            TcKimlikNo::MESSAGE
        );
    }
}
