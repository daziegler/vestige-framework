<?php

declare(strict_types=1);

namespace Vestige\Http\Content\Exceptions;

use RuntimeException;

final class UnreadableFileException extends RuntimeException implements ContentExceptionInterface
{
    public static function forPath(string $path): self
    {
        return new self(sprintf('File "%s" does not exist or is not readable.', $path));
    }
}
