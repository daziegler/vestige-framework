<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Options;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Exceptions\InvalidCookieException;
use Vestige\Http\SameSite;
use Vestige\Session\Options\SessionCookie;
use Vestige\Session\Options\SessionLifetime;

#[CoversClass(SessionCookie::class)]
final class SessionCookieTest extends TestCase
{
    #[Test]
    public function rejects_same_site_none_without_secure(): void
    {
        $this->expectException(InvalidCookieException::class);

        self::sessionCookie(secure: false, sameSite: SameSite::None);
    }

    #[Test]
    public function rejects_an_unsafe_name(): void
    {
        $this->expectException(InvalidCookieException::class);

        new SessionCookie(name: 'sid;evil', path: '/', secure: true, httpOnly: true, sameSite: SameSite::Lax);
    }

    #[Test]
    public function builds_the_live_cookie_for_a_session(): void
    {
        $sessionCookie = self::sessionCookie(secure: true, sameSite: SameSite::Lax);

        $cookie = $sessionCookie->liveCookie('abc', new SessionLifetime(seconds: 7200));

        self::assertSame('vestige_session', $sessionCookie->name());
        self::assertSame('vestige_session=abc; Max-Age=7200; Path=/; Secure; HttpOnly; SameSite=Lax', (string) $cookie);
    }

    #[Test]
    public function builds_the_expired_cookie(): void
    {
        $cookie = self::sessionCookie(secure: true, sameSite: SameSite::Lax)->expiredCookie();

        self::assertSame('vestige_session=; Max-Age=0; Path=/; Secure; HttpOnly; SameSite=Lax', (string) $cookie);
    }

    private static function sessionCookie(bool $secure, SameSite $sameSite): SessionCookie
    {
        return new SessionCookie(
            name: 'vestige_session',
            path: '/',
            secure: $secure,
            httpOnly: true,
            sameSite: $sameSite,
        );
    }
}
