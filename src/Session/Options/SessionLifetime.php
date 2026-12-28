<?php

declare(strict_types=1);

namespace Vestige\Session\Options;

use Vestige\Session\Exceptions\InvalidSessionOptionException;

final readonly class SessionLifetime
{
    /**
     * @throws InvalidSessionOptionException when $seconds is below 1
     */
    public function __construct(public int $seconds)
    {
        if ($seconds < 1) {
            throw InvalidSessionOptionException::lifetimeBelowOneSecond($seconds);
        }
    }
}
