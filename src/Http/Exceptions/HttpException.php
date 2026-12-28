<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use RuntimeException;
use Throwable;
use Vestige\Http\HttpStatus;

abstract class HttpException extends RuntimeException implements HttpStatusExceptionInterface
{
    /**
     * @param array<string, string> $headers
     * @throws UnexpectedStatusException when $status is not 4xx or 5xx
     */
    public function __construct(
        private readonly HttpStatus $status,
        ?string $message = null,
        ?Throwable $previous = null,
        private readonly array $headers = [],
    ) {
        if ($status->isError() === false) {
            throw UnexpectedStatusException::notAnError($status);
        }

        parent::__construct(
            $message ?? $status->reasonPhrase(),
            $status->value,
            $previous,
        );
    }

    public function getStatusCode(): HttpStatus
    {
        return $this->status;
    }

    /** @return array<string, string> */
    public function getHeaders(): array
    {
        return $this->headers;
    }
}
