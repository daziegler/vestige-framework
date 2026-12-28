<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Fixtures;

use Vestige\Http\SameSite;
use Vestige\Session\Options\GarbageCollection;
use Vestige\Session\Options\SessionCookie;
use Vestige\Session\Options\SessionLifetime;
use Vestige\Session\Options\SessionOptions;

final readonly class TestSessionOptions
{
    public static function withGarbageCollection(GarbageCollection $garbageCollection): SessionOptions
    {
        return new SessionOptions(
            cookie: new SessionCookie(
                name: 'vestige_session',
                path: '/',
                secure: true,
                httpOnly: true,
                sameSite: SameSite::Lax,
            ),
            lifetime: new SessionLifetime(seconds: 7200),
            storageDir: sys_get_temp_dir() . '/vestige_sessions',
            garbageCollection: $garbageCollection,
        );
    }
}
