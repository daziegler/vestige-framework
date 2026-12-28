<?php

declare(strict_types=1);

namespace Vestige\Session;

use Vestige\Http\SameSite;

final readonly class SessionOptions
{
    public function __construct(
        public string $cookieName,
        public string $cookiePath,
        public bool $cookieSecure,
        public bool $cookieHttpOnly,
        public SameSite $cookieSameSite,
        public int $lifetime,
        public string $storageDir,
        public int $gcDivisor,
        public ?string $cookieDomain = null,
    ) {}
}
