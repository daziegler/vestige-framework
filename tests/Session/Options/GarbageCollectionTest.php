<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Options;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Session\Exceptions\InvalidSessionOptionException;
use Vestige\Session\Options\GarbageCollection;

#[CoversClass(GarbageCollection::class)]
#[CoversClass(InvalidSessionOptionException::class)]
final class GarbageCollectionTest extends TestCase
{
    #[Test]
    public function runs_on_every_request_at_one_in_one(): void
    {
        self::assertTrue(GarbageCollection::oneIn(1)->shouldRun());
    }

    #[Test]
    public function never_runs_when_disabled(): void
    {
        self::assertFalse(GarbageCollection::disabled()->shouldRun());
    }

    #[Test]
    public function rejects_a_rate_below_one(): void
    {
        $this->expectException(InvalidSessionOptionException::class);

        GarbageCollection::oneIn(0);
    }
}
