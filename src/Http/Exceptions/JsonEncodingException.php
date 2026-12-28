<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use InvalidArgumentException;
use JsonException;

final class JsonEncodingException extends InvalidArgumentException implements HttpExceptionInterface
{
    public static function from(JsonException $jsonException): self
    {
        return new self(
            sprintf('Response data cannot be encoded as JSON: %s', $jsonException->getMessage()),
            0,
            $jsonException,
        );
    }
}
