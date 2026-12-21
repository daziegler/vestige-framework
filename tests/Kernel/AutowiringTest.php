<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel;

use Nyholm\Psr7\Factory\Psr17Factory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Kernel;

#[CoversClass(Kernel::class)]
final class AutowiringTest extends TestCase
{
    #[Test]
    public function injection_attributes_are_ignored(): void
    {
        self::assertSame('autowired', $this->bodyOf('/inject'));
    }

    private function bodyOf(string $path): string
    {
        $kernel = new Kernel(__DIR__ . '/apps/autowiring-app');
        $kernel->boot();

        $request = new Psr17Factory()->createServerRequest('GET', $path);

        return (string) $kernel->handle($request)->getBody();
    }
}
