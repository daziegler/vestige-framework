<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Vestige\Http\ControllerInterface;

final readonly class ClosureSharingController implements ControllerInterface
{
    public function __construct(
        private ClosureProbe $first,
        private ClosureProbe $second,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        if ($this->first !== $this->second) {
            return new Response(200, [], 'different');
        }

        return new Response(200, [], 'same');
    }
}
