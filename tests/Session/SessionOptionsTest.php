<?php

declare(strict_types=1);

namespace Vestige\Tests\Session;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\SameSite;
use Vestige\Session\Exceptions\InvalidSessionOptionException;
use Vestige\Session\SessionOptions;

#[CoversClass(SessionOptions::class)]
#[CoversClass(InvalidSessionOptionException::class)]
final class SessionOptionsTest extends TestCase
{
    #[Test]
    public function rejects_same_site_none_without_a_secure_cookie(): void
    {
        $this->expectException(InvalidSessionOptionException::class);

        self::options(cookieSecure: false, cookieSameSite: SameSite::None);
    }

    #[Test]
    public function accepts_same_site_none_with_a_secure_cookie(): void
    {
        $options = self::options(cookieSecure: true, cookieSameSite: SameSite::None);

        self::assertSame(SameSite::None, $options->cookieSameSite);
    }

    private static function options(bool $cookieSecure, SameSite $cookieSameSite): SessionOptions
    {
        return new SessionOptions(
            cookieName: 'vestige_session',
            cookiePath: '/',
            cookieSecure: $cookieSecure,
            cookieHttpOnly: true,
            cookieSameSite: $cookieSameSite,
            lifetime: 7200,
            storageDir: sys_get_temp_dir() . '/vestige_sessions',
            gcDivisor: 100,
        );
    }
}
