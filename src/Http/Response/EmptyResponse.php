<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

final readonly class EmptyResponse extends Response
{
    /**
     * @param array<string, string|list<string>> $headers
     * @throws ReservedHeaderException when $headers contains Content-Type
     */
    public function __construct(HttpStatus $status, array $headers = [])
    {
        parent::__construct(status: $status, content: null, headers: $headers);
    }
}
