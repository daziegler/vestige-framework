<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Container\Container;
use Vestige\Container\ServiceProviderInterface;
use Vestige\Kernel;
use Vestige\Tests\Kernel\Fixtures\InjectProbeRegisteringProvider;

#[CoversClass(Kernel::class)]
#[CoversClass(Container::class)]
final class AutowiringTest extends TestCase
{
    #[Test]
    public function injection_attributes_are_ignored(): void
    {
        self::assertSame('autowired', $this->bodyOf('/inject'));
    }

    #[Test]
    public function injection_attributes_are_ignored_for_registered_classes(): void
    {
        self::assertSame('autowired', $this->bodyOf('/inject', new InjectProbeRegisteringProvider()));
    }

    private function bodyOf(string $path, ServiceProviderInterface ...$providers): string
    {
        $kernel = new Kernel(basePath: __DIR__ . '/apps/autowiring-app', providers: array_values($providers));
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', $path);

        return (string) $kernel->handle($request)->getBody();
    }
}
