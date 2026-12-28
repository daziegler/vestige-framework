<?php

declare(strict_types=1);

namespace Vestige\Session\Options;

use Vestige\Http\Cookie;
use Vestige\Http\Exceptions\InvalidCookieException;
use Vestige\Http\SameSite;

final readonly class SessionCookie
{
    private Cookie $expiredCookie;

    /**
     * @throws InvalidCookieException when an attribute is not header-safe or SameSite is None without Secure
     */
    public function __construct(
        string $name,
        string $path,
        bool $secure,
        bool $httpOnly,
        SameSite $sameSite,
        ?string $domain = null,
    ) {
        $this->expiredCookie = Cookie::expired(
            name: $name,
            path: $path,
            domain: $domain,
            secure: $secure,
            httpOnly: $httpOnly,
            sameSite: $sameSite,
        );
    }

    public function name(): string
    {
        return $this->expiredCookie->name;
    }

    public function liveCookie(string $sessionId, SessionLifetime $lifetime): Cookie
    {
        return new Cookie(
            name: $this->expiredCookie->name,
            value: $sessionId,
            maxAge: $lifetime->seconds,
            path: $this->expiredCookie->path,
            domain: $this->expiredCookie->domain,
            secure: $this->expiredCookie->secure,
            httpOnly: $this->expiredCookie->httpOnly,
            sameSite: $this->expiredCookie->sameSite,
        );
    }

    public function expiredCookie(): Cookie
    {
        return $this->expiredCookie;
    }
}
