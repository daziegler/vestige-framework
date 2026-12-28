<?php

declare(strict_types=1);

namespace Vestige\Session\Storage;

use Vestige\Session\Exceptions\SessionStorageException;

interface SessionStorageInterface
{
    /**
     * @return array<string, mixed>|null null when there is no live record
     *
     * @throws SessionStorageException when the record exists but can't be read
     */
    public function read(string $id): ?array;

    /**
     * @param array<string, mixed> $data
     *
     * @throws SessionStorageException when the record can't be written
     */
    public function write(string $id, array $data, int $ttl): void;

    /** @throws SessionStorageException when the record exists but its lifetime can't be extended */
    public function touch(string $id): void;

    public function destroy(string $id): void;

    public function gc(): void;
}
