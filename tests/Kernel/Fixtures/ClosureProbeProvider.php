<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;

final class ClosureProbeProvider implements ServiceProviderInterface
{
    public function register(ContainerInterface $container): void
    {
        $container->bind(ClosureProbe::class, static fn(): ClosureProbe => new ClosureProbe());
    }
}
