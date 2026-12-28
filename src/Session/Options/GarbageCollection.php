<?php

declare(strict_types=1);

namespace Vestige\Session\Options;

use Vestige\Session\Exceptions\InvalidSessionOptionException;

final readonly class GarbageCollection
{
    private function __construct(private ?int $oneInRequests) {}

    /**
     * @throws InvalidSessionOptionException when $requests is below 1
     */
    public static function oneIn(int $requests): self
    {
        if ($requests < 1) {
            throw InvalidSessionOptionException::garbageCollectionRateBelowOne($requests);
        }

        return new self($requests);
    }

    public static function disabled(): self
    {
        return new self(oneInRequests: null);
    }

    public function shouldRun(): bool
    {
        if ($this->oneInRequests === null) {
            return false;
        }

        return random_int(1, $this->oneInRequests) === 1;
    }
}
