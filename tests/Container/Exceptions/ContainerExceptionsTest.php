<?php

declare(strict_types=1);

namespace Vestige\Tests\Container\Exceptions;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerExceptionInterface as PsrContainerExceptionInterface;
use Vestige\Container\Exceptions\BindingException;
use Vestige\Container\Exceptions\ContainerExceptionInterface;

#[CoversClass(BindingException::class)]
final class ContainerExceptionsTest extends TestCase
{
    #[Test]
    public function binding_exception_implements_vestige_and_psr_markers(): void
    {
        $exception = BindingException::alreadyBound('service');

        self::assertInstanceOf(ContainerExceptionInterface::class, $exception);
        self::assertInstanceOf(PsrContainerExceptionInterface::class, $exception);
    }
}
