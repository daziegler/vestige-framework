<?php

declare(strict_types=1);

namespace Vestige\Tests\Kernel\Fixtures;

use League\Container\Attribute\Inject;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Vestige\Http\ControllerInterface;

final readonly class InjectProbeController implements ControllerInterface
{
    public function __construct(#[Inject('probe.text')] private string $text = 'autowired') {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new Response(200, [], $this->text);
    }
}
