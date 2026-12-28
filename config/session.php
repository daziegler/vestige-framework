<?php

declare(strict_types=1);

use Vestige\Environment;
use Vestige\Http\SameSite;
use Vestige\Session\SessionOptions;

return [
    'options' => new SessionOptions(
        cookieName: 'vestige_session',
        cookiePath: '/',
        cookieSecure: Environment::fromGlobals() !== Environment::Development,
        cookieHttpOnly: true,
        cookieSameSite: SameSite::Lax,
        lifetime: 7200,
        storageDir: sys_get_temp_dir() . '/vestige_sessions',
        gcDivisor: 100,
    ),
];
