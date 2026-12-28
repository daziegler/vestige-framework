<?php

declare(strict_types=1);

namespace Vestige\Session;

use Vestige\Http\SameSite;
use Vestige\Session\Exceptions\InvalidSessionOptionException;

final readonly class SessionOptions
{
    /**
     * @throws InvalidSessionOptionException when SameSite is None without a secure cookie
     */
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
    ) {
        if ($cookieSameSite === SameSite::None && $cookieSecure === false) {
            throw InvalidSessionOptionException::sameSiteNoneWithoutSecure();
        }
    }
}
