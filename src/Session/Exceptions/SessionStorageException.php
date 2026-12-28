<?php

declare(strict_types=1);

namespace Vestige\Session\Exceptions;

use RuntimeException;

final class SessionStorageException extends RuntimeException implements SessionExceptionInterface
{
    public static function notWritable(string $dir, ?string $reason = null): self
    {
        return self::withReason(
            sprintf('Session storage directory "%s" is not writable or could not be created', $dir),
            $reason,
        );
    }

    public static function writeFailed(string $path, ?string $reason = null): self
    {
        return self::withReason(sprintf('Failed to write session file "%s"', $path), $reason);
    }

    public static function readFailed(string $path, ?string $reason): self
    {
        return self::withReason(sprintf('Failed to read session file "%s"', $path), $reason);
    }

    public static function touchFailed(string $path, ?string $reason): self
    {
        return self::withReason(sprintf('Failed to extend the lifetime of session file "%s"', $path), $reason);
    }

    public static function invalidId(string $id): self
    {
        return new self(sprintf('Session id "%s" is malformed.', $id));
    }

    private static function withReason(string $failure, ?string $reason): self
    {
        if ($reason === null) {
            return new self(sprintf('%s.', $failure));
        }

        return new self(sprintf('%s: %s', $failure, $reason));
    }
}
