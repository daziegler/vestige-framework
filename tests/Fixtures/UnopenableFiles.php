<?php

declare(strict_types=1);

namespace Vestige\Tests\Fixtures;

/**
 * Stream wrapper for a directory whose files pass every check but can't be opened, created or touched, as when they
 * belong to another user or the process has too many files open.
 */
final class UnopenableFiles
{
    public const string DIRECTORY = 'unopenable://directory';

    private const string PROTOCOL = 'unopenable';
    private const int DIRECTORY_MODE = 0o040777;
    private const int FILE_MODE = 0o100666;

    /** @var resource|null set by PHP */
    public mixed $context = null;

    public static function register(): void
    {
        stream_wrapper_register(self::PROTOCOL, self::class);
    }

    public static function unregister(): void
    {
        stream_wrapper_unregister(self::PROTOCOL);
    }

    /** @return array{mode: int} */
    public function url_stat(string $path, int $flags): array
    {
        if ($path === self::DIRECTORY) {
            return ['mode' => self::DIRECTORY_MODE];
        }

        return ['mode' => self::FILE_MODE];
    }

    public function stream_open(string $path, string $mode, int $options, ?string &$openedPath): bool
    {
        return false;
    }
}
