<?php

declare(strict_types=1);

namespace Vestige\Session\Exceptions;

use InvalidArgumentException;

final class InvalidSessionOptionException extends InvalidArgumentException implements SessionExceptionInterface
{
    public static function forKey(string $key, string $expected, mixed $value): self
    {
        return new self(sprintf('Config "%s" expects %s, got %s.', $key, $expected, get_debug_type($value)));
    }

    public static function lifetimeBelowOneSecond(int $seconds): self
    {
        return new self(sprintf('Session lifetime must be at least 1 second, got %d.', $seconds));
    }

    public static function garbageCollectionRateBelowOne(int $requests): self
    {
        return new self(sprintf(
            'Session garbage collection must run at least one in 1 requests, got one in %d. Use disabled() to turn it off.',
            $requests,
        ));
    }
}
