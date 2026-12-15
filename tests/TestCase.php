<?php

declare(strict_types=1);

namespace Epigra\Tests;

use Epigra\TCKimlikServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
	protected function getPackageProviders($app): array
	{
		return [TCKimlikServiceProvider::class];
	}
}
