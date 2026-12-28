<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Options;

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
        self::assertSame(1, new SessionLifetime(seconds: 1)->seconds);
    }

    #[Test]
    #[DataProvider('secondsBelowOne')]
    public function rejects_a_lifetime_below_one_second(int $seconds): void
    {
        $this->expectException(InvalidSessionOptionException::class);

        new SessionLifetime(seconds: $seconds);
    }

    /** @return iterable<string, array{int}> */
    public static function secondsBelowOne(): iterable
    {
        yield 'zero' => [0];
        yield 'negative' => [-1];
    }
}
