<?php

declare(strict_types=1);

namespace Vestige\Tests\Fixtures;

use Vestige\Environment;

final readonly class AppEnvSnapshot
{
    private function __construct(
        private mixed $envValue,
        private mixed $serverValue,
        private string|false $processValue,
    ) {}

    public static function take(): self
    {
        return new self(
            $_ENV[Environment::VARIABLE] ?? null,
            $_SERVER[Environment::VARIABLE] ?? null,
            getenv(Environment::VARIABLE),
        );
    }

    public static function clear(): void
    {
        unset($_ENV[Environment::VARIABLE], $_SERVER[Environment::VARIABLE]);
        putenv(Environment::VARIABLE);
    }

    public function restore(): void
    {
        self::clear();

        if ($this->envValue !== null) {
            $_ENV[Environment::VARIABLE] = $this->envValue;
        }

        if ($this->serverValue !== null) {
            $_SERVER[Environment::VARIABLE] = $this->serverValue;
        }

        if ($this->processValue !== false) {
            putenv(sprintf('%s=%s', Environment::VARIABLE, $this->processValue));
        }
    }
}
