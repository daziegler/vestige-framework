<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Kernel;

#[CoversClass(Kernel::class)]
final class KernelEnvironmentTest extends TestCase
{
    #[Test]
    public function environment_is_resolved_after_loading_dot_env(): void
    {
        $kernel = new Kernel(__DIR__ . '/apps/env-app');
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', '/');

        self::assertSame('development', (string) $kernel->handle($request)->getBody());
    }

    protected function setUp(): void
    {
        self::clearAppEnv();
    }

    protected function tearDown(): void
    {
        self::clearAppEnv();
    }

    private static function clearAppEnv(): void
    {
        unset($_ENV['APP_ENV'], $_SERVER['APP_ENV']);
        putenv('APP_ENV');
    }
}
