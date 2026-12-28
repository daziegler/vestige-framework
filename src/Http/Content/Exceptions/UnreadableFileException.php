<?php

declare(strict_types=1);

namespace Vestige\Http\Content\Exceptions;

use RuntimeException;

final class UnreadableFileException extends RuntimeException implements ContentExceptionInterface
{
    /**
     * @param string|null $reason PHP's warning when the file passed the checks but could not be opened
     */
    public static function forPath(string $path, ?string $reason = null): self
    {
        if ($reason === null) {
            return new self(sprintf('File "%s" does not exist or is not readable.', $path));
        }

        return new self(sprintf('File "%s" could not be opened: %s', $path, $reason));
    }
}
