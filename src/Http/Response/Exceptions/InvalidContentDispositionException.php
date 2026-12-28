<?php

declare(strict_types=1);

namespace Vestige\Http\Response\Exceptions;

use InvalidArgumentException;

final class InvalidContentDispositionException extends InvalidArgumentException implements ResponseExceptionInterface
{
    public static function emptyFileName(): self
    {
        return new self('Content-Disposition needs a non-empty file name.');
    }
}
