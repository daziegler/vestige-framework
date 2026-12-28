<?php

declare(strict_types=1);

namespace Vestige\Tests\Http;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Vestige\Container\Container;
use Vestige\Http\NyholmPsr17Provider;

#[CoversClass(NyholmPsr17Provider::class)]
final class NyholmPsr17ProviderTest extends TestCase
{
    #[Test]
    public function binds_the_psr17_response_and_stream_factories(): void
    {
        $container = new Container();

        new NyholmPsr17Provider()->register($container);

        self::assertInstanceOf(ResponseFactoryInterface::class, $container->get(ResponseFactoryInterface::class));
        self::assertInstanceOf(StreamFactoryInterface::class, $container->get(StreamFactoryInterface::class));
    }
}
