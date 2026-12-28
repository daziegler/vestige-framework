<?php

declare(strict_types=1);

use Vestige\Environment;
use Vestige\Http\SameSite;
use Vestige\Session\Options\GarbageCollection;
use Vestige\Session\Options\SessionCookie;
use Vestige\Session\Options\SessionLifetime;
use Vestige\Session\Options\SessionOptions;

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
