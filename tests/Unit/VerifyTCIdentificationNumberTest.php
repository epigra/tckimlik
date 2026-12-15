<?php

declare(strict_types=1);

namespace Epigra\Tests\Unit;

use Epigra\TcKimlik;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VerifyTCIdentificationNumberTest extends TestCase
{
	#[DataProvider('validNumbers')]
	public function test_accepts_valid_number(string $number): void
	{
		$this->assertTrue(TcKimlik::verify($number));
		$this->assertTrue(TcKimlik::verify((int) $number));
		$this->assertTrue(TcKimlik::verify(['tcno' => $number]));
		$this->assertTrue(TcKimlik::verify([$number]));
	}

	public static function validNumbers(): array
	{
		return [
			'positive 10th-digit sum' => ['10774881040'],
			// 1+0+0+0+0 = 1 and 9+9+9+9 = 36, so 1 * 7 - 36 = -29: the 10th digit is 1, not -9.
			'negative 10th-digit sum' => ['19090909018'],
		];
	}

	#[DataProvider('invalidInputs')]
	public function test_rejects_invalid_input(mixed $input): void
	{
		$this->assertFalse(TcKimlik::verify($input));
	}

	public static function invalidInputs(): array
	{
		return [
			'wrong 10th digit' => ['10774881050'],
			'wrong 11th digit' => ['10774881042'],
			'leading zero' => ['00000000000'],
			'odd last digit' => ['10000000001'],
			'too short' => ['1077488104'],
			'too long' => ['107748810400'],
			'letter' => ['1077488104a'],
			'comma as last character' => ['1077488104,'],
			'trailing newline' => ["10774881040\n"],
			'empty string' => [''],
			'null' => [null],
			'float' => [10774881040.0],
			'bool' => [true],
			'nested array' => [['tcno' => ['10774881040']]],
			'empty array' => [[]],
		];
	}
}
