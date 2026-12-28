<?php

declare(strict_types=1);

namespace Vestige\Config;

use Dotenv\Dotenv;
use Dotenv\Repository\Adapter\PutenvAdapter;
use Dotenv\Repository\RepositoryBuilder;

final readonly class DotenvLoader
{
    public function load(string $directory): void
    {
        $repository = RepositoryBuilder::createWithDefaultAdapters()
            ->addReader(PutenvAdapter::class)
            ->immutable()
            ->make();

        Dotenv::create($repository, $directory)->safeLoad();
    }
}
