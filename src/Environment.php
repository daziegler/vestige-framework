<?php

declare(strict_types=1);

namespace Vestige;

use Vestige\Exceptions\EnvironmentException;

enum Environment: string
{
    case Development = 'development';
    case Production = 'production';
    case Testing = 'testing';

    public const string VARIABLE = 'APP_ENV';

    /**
     * Real environment variables reach $_ENV only when variables_order includes E; php.ini-production omits it.
     *
     * @throws EnvironmentException when APP_ENV is unset or not one of the cases
     */
    public static function fromGlobals(): self
    {
        $value = $_ENV[self::VARIABLE] ?? $_SERVER[self::VARIABLE] ?? self::processValue();
        if ($value === null) {
            throw EnvironmentException::missing();
        }

        if (is_string($value) === false) {
            throw EnvironmentException::notAString($value);
        }

        $environment = self::tryFrom($value);
        if ($environment === null) {
            throw EnvironmentException::unknown($value);
        }

        return $environment;
    }

    private static function processValue(): ?string
    {
        $value = getenv(self::VARIABLE);
        if ($value === false) {
            return null;
        }

        return $value;
    }
}
