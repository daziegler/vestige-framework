<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Routing\Exceptions;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Exceptions\HttpExceptionInterface;
use Vestige\Http\Routing\Exceptions\InvalidRouteException;
use Vestige\Http\Routing\Exceptions\RoutingExceptionInterface;
use Vestige\Http\Routing\Exceptions\UnknownDispatchResultException;

#[CoversClass(InvalidRouteException::class)]
#[CoversClass(UnknownDispatchResultException::class)]
final class RoutingExceptionsTest extends TestCase
{
    #[Test]
    public function invalid_route_exception_implements_the_routing_and_http_markers(): void
    {
        $exception = InvalidRouteException::forNonController('NotAController');

        self::assertInstanceOf(RoutingExceptionInterface::class, $exception);
        self::assertInstanceOf(HttpExceptionInterface::class, $exception);
    }

    #[Test]
    public function unknown_dispatch_result_exception_implements_the_routing_marker(): void
    {
        self::assertInstanceOf(RoutingExceptionInterface::class, UnknownDispatchResultException::fromFastRoute());
    }
}
