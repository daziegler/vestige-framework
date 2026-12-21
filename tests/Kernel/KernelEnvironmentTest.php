<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Kernel;
use Vestige\Tests\Fixtures\AppEnvSnapshot;

#[CoversClass(Kernel::class)]
final class KernelEnvironmentTest extends TestCase
{
    private AppEnvSnapshot $appEnvSnapshot;

    #[Test]
    public function environment_is_resolved_after_loading_dot_env(): void
    {
        $kernel = new Kernel(basePath: __DIR__ . '/apps/env-app', providers: []);
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', '/');

        self::assertSame('development', (string) $kernel->handle($request)->getBody());
    }

    protected function setUp(): void
    {
        $this->appEnvSnapshot = AppEnvSnapshot::take();
        AppEnvSnapshot::clear();
    }

    protected function tearDown(): void
    {
        $this->appEnvSnapshot->restore();
    }
}
