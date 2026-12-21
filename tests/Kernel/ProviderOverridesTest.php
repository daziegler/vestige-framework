<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Container\Exceptions\BindingException;
use Vestige\Kernel;
use Vestige\Tests\Kernel\Fixtures\GreetingReplacingProvider;

#[CoversClass(Kernel::class)]
final class ProviderOverridesTest extends TestCase
{
    #[Test]
    public function provider_instances_can_replace_configured_bindings(): void
    {
        self::assertSame('Hello from override', $this->greetingFrom('override-app'));
    }

    #[Test]
    public function provider_instances_register_before_eager_loading(): void
    {
        self::assertSame('Hello from override', $this->greetingFrom('override-eager-app'));
    }

    #[Test]
    public function providers_cannot_rebind_kernel_services(): void
    {
        $kernel = new Kernel(basePath: __DIR__ . '/apps/kernel-rebind-app', providers: []);

        $this->expectException(BindingException::class);
        $kernel->boot();
    }

    private function greetingFrom(string $app): string
    {
        $kernel = new Kernel(
            basePath: __DIR__ . '/apps/' . $app,
            providers: [new GreetingReplacingProvider('Hello from override')],
        );
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', '/');

        return (string) $kernel->handle($request)->getBody();
    }
}
