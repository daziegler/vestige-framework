<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Fixtures;

use Vestige\Http\SameSite;
use Vestige\Session\SessionOptions;

final readonly class TestSessionOptions
{
    public static function withGcDivisor(int $gcDivisor): SessionOptions
    {
        return new SessionOptions(
            cookieName: 'vestige_session',
            cookiePath: '/',
            cookieDomain: null,
            cookieSecure: true,
            cookieHttpOnly: true,
            cookieSameSite: SameSite::Lax,
            lifetime: 7200,
            storageDir: sys_get_temp_dir() . '/vestige_sessions',
            gcDivisor: $gcDivisor,
        );
    }
}
