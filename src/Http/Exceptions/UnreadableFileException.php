<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use RuntimeException;

final class UnreadableFileException extends RuntimeException implements HttpExceptionInterface
{
    public static function forPath(string $path): self
    {
        return new self(sprintf('File "%s" does not exist or is not readable.', $path));
    }
}
