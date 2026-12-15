<?php

declare(strict_types=1);

namespace Epigra\Tests\Unit;

use Epigra\Rules\TcKimlikNo;
use Epigra\Tests\TestCase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

class ValidatorTest extends TestCase
{
	public static function rules(): array
	{
		return [
			'string rule' => ['tckimlik'],
			'rule object' => [new TcKimlikNo()],
		];
	}

	#[DataProvider('rules')]
	public function test_passes_for_valid_number(mixed $rule): void
	{
		$validator = Validator::make(['tcno' => '19090909018'], ['tcno' => ['required', $rule]]);

		$this->assertTrue($validator->passes());
	}

	#[DataProvider('rules')]
	public function test_fails_with_default_message(mixed $rule): void
	{
		$validator = Validator::make(['tcno' => '10774881050'], ['tcno' => ['required', $rule]]);

		$this->assertTrue($validator->fails());
		$this->assertSame(TcKimlikNo::MESSAGE, $validator->errors()->first('tcno'));
	}

	#[DataProvider('rules')]
	public function test_translation_replaces_default_message(mixed $rule): void
	{
		Lang::addLines(['validation.tckimlik' => ':attribute geçerli değil.'], 'en');

		$validator = Validator::make(['tcno' => '10774881050'], ['tcno' => ['required', $rule]]);

		$this->assertSame('tcno geçerli değil.', $validator->errors()->first('tcno'));
	}
}
