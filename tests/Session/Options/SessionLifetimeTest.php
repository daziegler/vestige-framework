<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Options;

use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Session\Exceptions\InvalidSessionOptionException;
use Vestige\Session\Options\SessionLifetime;

#[CoversClass(SessionLifetime::class)]
#[CoversClass(InvalidSessionOptionException::class)]
final class SessionLifetimeTest extends TestCase
{
    #[Test]
    public function accepts_one_second(): void
    {
        self::assertSame(1, SessionLifetime::seconds(1)->seconds);
    }

    #[Test]
    public function converts_minutes_to_seconds(): void
    {
        self::assertSame(120, SessionLifetime::minutes(2)->seconds);
    }

    #[Test]
    public function converts_hours_to_seconds(): void
    {
        self::assertSame(7200, SessionLifetime::hours(2)->seconds);
    }

    /**
     * @param Closure(): SessionLifetime $build
     */
    #[Test]
    #[DataProvider('lifetimesBelowOneSecond')]
    public function rejects_a_lifetime_below_one_second(Closure $build): void
    {
        $this->expectException(InvalidSessionOptionException::class);

        $build();
    }

    /** @return iterable<string, array{Closure(): SessionLifetime}> */
    public static function lifetimesBelowOneSecond(): iterable
    {
        yield 'zero seconds' => [static fn(): SessionLifetime => SessionLifetime::seconds(0)];
        yield 'negative seconds' => [static fn(): SessionLifetime => SessionLifetime::seconds(-1)];
        yield 'zero minutes' => [static fn(): SessionLifetime => SessionLifetime::minutes(0)];
        yield 'zero hours' => [static fn(): SessionLifetime => SessionLifetime::hours(0)];
    }
}
