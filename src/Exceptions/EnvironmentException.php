<?php

declare(strict_types=1);

namespace Vestige\Exceptions;

use RuntimeException;
use Vestige\Environment;

final class EnvironmentException extends RuntimeException implements KernelExceptionInterface
{
    public static function missing(): self
    {
        return new self(sprintf(
            '%s is not set. Set it to one of: %s.',
            Environment::VARIABLE,
            self::allowedValues(),
        ));
    }

    public static function notAString(mixed $value): self
    {
        return new self(sprintf(
            '%s must be a string, %s given.',
            Environment::VARIABLE,
            get_debug_type($value),
        ));
    }

    public static function unknown(string $value): self
    {
        return new self(sprintf(
            '%s "%s" is not one of: %s.',
            Environment::VARIABLE,
            $value,
            self::allowedValues(),
        ));
    }

    private static function allowedValues(): string
    {
        return implode(', ', array_column(Environment::cases(), 'value'));
    }
}
