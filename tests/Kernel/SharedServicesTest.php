<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Container\ServiceProviderInterface;
use Vestige\Kernel;
use Vestige\Tests\Kernel\Fixtures\ClosureProbeReplacingProvider;

#[CoversClass(Kernel::class)]
final class SharedServicesTest extends TestCase
{
    #[Test]
    public function autowired_classes_are_shared_by_default(): void
    {
        self::assertSame('same', $this->bodyOf('/autowired'));
    }

    #[Test]
    public function closure_bindings_are_shared_by_default(): void
    {
        self::assertSame('same', $this->bodyOf('/closure'));
    }

    #[Test]
    public function replaced_bindings_stay_shared(): void
    {
        self::assertSame('same', $this->bodyOf('/closure', new ClosureProbeReplacingProvider()));
    }

    private function bodyOf(string $path, ServiceProviderInterface ...$providers): string
    {
        $kernel = new Kernel(basePath: __DIR__ . '/apps/shared-app', providers: array_values($providers));
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', $path);

        return (string) $kernel->handle($request)->getBody();
    }
}
