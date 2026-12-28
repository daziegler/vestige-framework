<?php

declare(strict_types=1);

namespace Vestige\Tests\Container\Fixtures;

final readonly class DependentService implements ServiceInterface
{
    public function __construct(public SimpleService $dependency) {}
}
