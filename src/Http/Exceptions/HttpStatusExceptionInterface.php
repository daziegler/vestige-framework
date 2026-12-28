<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use Vestige\Http\HttpStatus;

interface HttpStatusExceptionInterface extends HttpExceptionInterface
{
    public function getStatusCode(): HttpStatus;

    /** @return array<string, string> */
    public function getHeaders(): array;
}
