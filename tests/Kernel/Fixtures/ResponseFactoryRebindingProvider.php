<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseFactoryInterface;
use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;

final class ResponseFactoryRebindingProvider implements ServiceProviderInterface
{
    public function register(ContainerInterface $container): void
    {
        $container->bind(ResponseFactoryInterface::class, new Psr17Factory());
    }
}
