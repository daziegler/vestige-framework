<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;

final readonly class GreetingReplacingProvider implements ServiceProviderInterface
{
    public function __construct(private string $message) {}

    public function register(ContainerInterface $container): void
    {
        $container->replace(Greeting::class, new Greeting($this->message));
    }
}
