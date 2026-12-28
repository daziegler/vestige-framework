<?php

declare(strict_types=1);

namespace Vestige\Http;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Psr\Http\Message\ServerRequestInterface;

final readonly class ServerRequestReader
{
    public function fromGlobals(): ServerRequestInterface
    {
        $psr17Factory = new Psr17Factory();
        $serverRequestCreator = new ServerRequestCreator($psr17Factory, $psr17Factory, $psr17Factory, $psr17Factory);

        return $serverRequestCreator->fromGlobals();
    }
}
