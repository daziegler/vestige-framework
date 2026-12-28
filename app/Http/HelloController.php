<?php

declare(strict_types=1);

namespace App\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Vestige\Http\ControllerInterface;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

final class HelloController implements ControllerInterface
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new Response(HttpStatus::Ok, ['Content-Type' => 'text/plain'], 'Hello, Vestige!');
    }
}
