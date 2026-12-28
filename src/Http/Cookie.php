<?php

declare(strict_types=1);

namespace Vestige\Http;

use Stringable;
use Vestige\Http\Exceptions\InvalidCookieException;

final readonly class Cookie implements Stringable
{
    private const string NAME_PATTERN = '/\A[!#$%&\'*+\-.^_`|~0-9A-Za-z]+\z/';

    /**
     * @throws InvalidCookieException when the name is not an RFC 6265 token, another attribute contains ";" or
     *     control characters, or SameSite=None comes without Secure
     */
    public function __construct(
        public string $name,
        public string $value,
        public int $maxAge,
        public string $path,
        public ?string $domain,
        public bool $secure,
        public bool $httpOnly,
        public SameSite $sameSite,
    ) {
        $this->assertValidName();
        $this->assertHeaderSafe('value', $this->value);
        $this->assertHeaderSafe('path', $this->path);
        if ($this->domain !== null) {
            $this->assertHeaderSafe('domain', $this->domain);
        }

        if ($this->sameSite === SameSite::None && $this->secure === false) {
            throw InvalidCookieException::sameSiteNoneWithoutSecure();
        }
    }

    public static function expired(
        string $name,
        string $path,
        ?string $domain,
        bool $secure,
        bool $httpOnly,
        SameSite $sameSite,
    ): self {
        return new self($name, '', 0, $path, $domain, $secure, $httpOnly, $sameSite);
    }

    public function __toString(): string
    {
        $parts = [
            sprintf('%s=%s', $this->name, $this->value),
            sprintf('Max-Age=%d', $this->maxAge),
            sprintf('Path=%s', $this->path),
        ];

        if ($this->domain !== null) {
            $parts[] = sprintf('Domain=%s', $this->domain);
        }

        if ($this->secure) {
            $parts[] = 'Secure';
        }

        if ($this->httpOnly) {
            $parts[] = 'HttpOnly';
        }

        $parts[] = sprintf('SameSite=%s', $this->sameSite->value);

        return implode('; ', $parts);
    }

    private function assertValidName(): void
    {
        if (preg_match(self::NAME_PATTERN, $this->name) !== 1) {
            throw InvalidCookieException::invalidName();
        }
    }

    private function assertHeaderSafe(string $attribute, string $value): void
    {
        if (preg_match('/[\x00-\x1F\x7F;]/', $value) === 1) {
            throw InvalidCookieException::unsafeAttribute($attribute);
        }
    }
}
