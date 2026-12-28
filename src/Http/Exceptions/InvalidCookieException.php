<?php

declare(strict_types=1);

namespace Vestige\Http\Exceptions;

use InvalidArgumentException;

final class InvalidCookieException extends InvalidArgumentException implements HttpExceptionInterface
{
    public static function sameSiteNoneWithoutSecure(): self
    {
        return new self('SameSite=None requires the Secure attribute.');
    }

    public static function invalidName(): self
    {
        return new self('Cookie name must be a non-empty run of letters, digits and !#$%&\'*+-.^_`|~.');
    }

    public static function unsafeAttribute(string $attribute): self
    {
        return new self(sprintf('Cookie %s must not contain ";" or control characters.', $attribute));
    }
}
