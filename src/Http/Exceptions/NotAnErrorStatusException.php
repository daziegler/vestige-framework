<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use InvalidArgumentException;
use Vestige\Http\HttpStatus;

final class NotAnErrorStatusException extends InvalidArgumentException implements HttpExceptionInterface
{
    public static function forStatus(HttpStatus $status): self
    {
        return new self(sprintf(
            '%d %s is not an error status; expected 4xx or 5xx.',
            $status->value,
            $status->reasonPhrase(),
        ));
    }
}
