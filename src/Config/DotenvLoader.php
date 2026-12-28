<?php

declare(strict_types=1);

namespace Vestige\Config;

use Dotenv\Dotenv;

final readonly class DotenvLoader
{
    public function load(string $directory): void
    {
        Dotenv::createImmutable($directory)->safeLoad();
    }
}
