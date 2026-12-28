<?php

declare(strict_types=1);

use Vestige\Environment;
use Vestige\Http\SameSite;
use Vestige\Session\GarbageCollection;
use Vestige\Session\SessionCookie;
use Vestige\Session\SessionLifetime;
use Vestige\Session\SessionOptions;

return [
    'options' => new SessionOptions(
        cookie: new SessionCookie(
            name: 'vestige_session',
            path: '/',
            secure: Environment::fromGlobals() !== Environment::Development,
            httpOnly: true,
            sameSite: SameSite::Lax,
        ),
        lifetime: new SessionLifetime(seconds: 7200),
        storageDir: sys_get_temp_dir() . '/vestige_sessions',
        garbageCollection: GarbageCollection::oneIn(100),
    ),
];
