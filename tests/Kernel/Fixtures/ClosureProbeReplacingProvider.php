<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;

final class ClosureProbeReplacingProvider implements ServiceProviderInterface
{
    public function register(ContainerInterface $container): void
    {
        $container->replace(ClosureProbe::class, static fn(): ClosureProbe => new ClosureProbe());
    }
}
