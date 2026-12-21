<?php

declare(strict_types=1);

namespace Vestige;

enum Environment: string
{
    case Development = 'development';
    case Production = 'production';
    case Testing = 'testing';

    /**
     * Real environment variables reach $_ENV only when variables_order includes E; php.ini-production omits it.
     */
    public static function fromGlobals(): self
    {
        $value = $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? getenv('APP_ENV');
        if (is_string($value) === false) {
            return self::Production;
        }

        return self::tryFrom($value) ?? self::Production;
    }
}
