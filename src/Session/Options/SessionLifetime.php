<?php

declare(strict_types=1);

namespace Vestige\Session\Options;

use Vestige\Session\Exceptions\InvalidSessionOptionException;

final readonly class SessionLifetime
{
    private const int SECONDS_PER_MINUTE = 60;
    private const int SECONDS_PER_HOUR = 3600;

    /**
     * @throws InvalidSessionOptionException when $seconds is below 1
     */
    private function __construct(public int $seconds)
    {
        if ($seconds < 1) {
            throw InvalidSessionOptionException::lifetimeBelowOneSecond($seconds);
        }
    }

    /**
     * @throws InvalidSessionOptionException when the lifetime is below 1 second
     */
    public static function seconds(int $seconds): self
    {
        return new self($seconds);
    }

    /**
     * @throws InvalidSessionOptionException when the lifetime is below 1 second
     */
    public static function minutes(int $minutes): self
    {
        return new self($minutes * self::SECONDS_PER_MINUTE);
    }

    /**
     * @throws InvalidSessionOptionException when the lifetime is below 1 second
     */
    public static function hours(int $hours): self
    {
        return new self($hours * self::SECONDS_PER_HOUR);
    }
}
