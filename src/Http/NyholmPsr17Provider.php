<?php

declare(strict_types=1);

namespace Vestige\Http;

use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;

final class NyholmPsr17Provider implements ServiceProviderInterface
{
    public function register(ContainerInterface $container): void
    {
        $psr17Factory = new Psr17Factory();
        $container->bind(ResponseFactoryInterface::class, $psr17Factory);
        $container->bind(StreamFactoryInterface::class, $psr17Factory);
    }
}
