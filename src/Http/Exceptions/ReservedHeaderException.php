<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use InvalidArgumentException;

final class ReservedHeaderException extends InvalidArgumentException implements HttpExceptionInterface
{
    public static function contentType(): self
    {
        return new self('Content-Type comes from the response content; remove it from the headers.');
    }

    public static function location(): self
    {
        return new self('Location comes from the redirect target; remove it from the headers.');
    }

    public static function contentDisposition(): self
    {
        return new self('Content-Disposition comes from the file response; remove it from the headers.');
    }

    public static function contentLength(): self
    {
        return new self('Content-Length comes from the file response; remove it from the headers.');
    }
}
