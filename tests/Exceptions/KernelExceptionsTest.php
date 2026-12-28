<?php

declare(strict_types=1);

namespace Vestige\Tests\Exceptions;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Exceptions\EnvironmentException;
use Vestige\Exceptions\KernelExceptionInterface;
use Vestige\Exceptions\KernelNotBootedException;
use Vestige\Exceptions\RoutesFileException;

#[CoversClass(EnvironmentException::class)]
#[CoversClass(KernelNotBootedException::class)]
#[CoversClass(RoutesFileException::class)]
final class KernelExceptionsTest extends TestCase
{
    #[Test]
    public function environment_exception_implements_marker(): void
    {
        self::assertInstanceOf(KernelExceptionInterface::class, EnvironmentException::missing());
    }

    #[Test]
    public function kernel_not_booted_exception_implements_marker(): void
    {
        self::assertInstanceOf(KernelExceptionInterface::class, KernelNotBootedException::create());
    }

    #[Test]
    public function routes_file_exception_implements_marker(): void
    {
        self::assertInstanceOf(KernelExceptionInterface::class, RoutesFileException::missing('/app/routes.php'));
    }
}
