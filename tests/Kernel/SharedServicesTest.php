<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Kernel;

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

    private function bodyOf(string $path): string
    {
        $kernel = new Kernel(__DIR__ . '/apps/shared-app');
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', $path);

        return (string) $kernel->handle($request)->getBody();
    }
}
