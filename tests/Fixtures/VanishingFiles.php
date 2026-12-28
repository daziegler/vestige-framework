<?php

declare(strict_types=1);

namespace Vestige\Tests\Fixtures;

/**
 * Stream wrapper for files that exist until something opens them, as when another process deletes a file between the
 * check and the read.
 */
final class VanishingFiles
{
    public const string DIRECTORY = 'vanishing://directory';

    private const string PROTOCOL = 'vanishing';
    private const int FILE_MODE = 0o100666;

    /** @var resource|null set by PHP */
    public mixed $context = null;

    /** @var array<string, true> */
    private static array $vanishedPaths = [];

    public static function register(): void
    {
        self::$vanishedPaths = [];
        stream_wrapper_register(self::PROTOCOL, self::class);
    }

    public static function unregister(): void
    {
        stream_wrapper_unregister(self::PROTOCOL);
    }

    /** @return array{mode: int}|false */
    public function url_stat(string $path, int $flags): array|false
    {
        if (isset(self::$vanishedPaths[$path])) {
            return false;
        }

        return ['mode' => self::FILE_MODE];
    }

    public function stream_open(string $path, string $mode, int $options, ?string &$openedPath): bool
    {
        self::$vanishedPaths[$path] = true;

        return false;
    }
}
