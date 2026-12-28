<?php

declare(strict_types=1);

namespace Vestige\Session\Storage;

use FilesystemIterator;
use Psr\Clock\ClockInterface;
use SplFileInfo;
use Vestige\Filesystem\FileOperation;
use Vestige\Session\Exceptions\SessionStorageException;
use Vestige\Session\SessionId;

final readonly class FileSessionStorage implements SessionStorageInterface
{
    public function __construct(
        private string $dir,
        private ClockInterface $clock,
    ) {}

    public function read(string $id): ?array
    {
        $path = $this->path($id);
        $raw = $this->contentsOf($path);
        if ($raw === null) {
            return null;
        }

        $payload = $this->decode($raw);
        if ($payload === null) {
            return null;
        }

        if ($this->expired($path, $payload['ttl'])) {
            $this->removeIfExists($path);

            return null;
        }

        return $payload['data'];
    }

    public function write(string $id, array $data, int $ttl): void
    {
        $path = $this->path($id);
        $this->ensureDir();

        $json = json_encode(['ttl' => $ttl, 'data' => $data]);
        if ($json === false) {
            throw SessionStorageException::writeFailed($path, json_last_error_msg());
        }

        $creating = FileOperation::attempt(fn(): string|false => tempnam($this->dir, 'tmp'));
        $tmp = $creating->result;
        if ($tmp === false) {
            throw SessionStorageException::writeFailed($path, $creating->warning);
        }

        $writing = FileOperation::attempt(static fn(): int|false => file_put_contents($tmp, $json));
        if ($writing->result === false) {
            $this->removeIfExists($tmp);

            throw SessionStorageException::writeFailed($path, $writing->warning);
        }

        @touch($tmp, $this->clock->now()->getTimestamp());
        $renaming = FileOperation::attempt(static fn(): bool => rename($tmp, $path));
        if ($renaming->result === false) {
            $this->removeIfExists($tmp);

            throw SessionStorageException::writeFailed($path, $renaming->warning);
        }
    }

    public function touch(string $id): void
    {
        $path = $this->path($id);
        if (is_file($path) === false) {
            return;
        }

        $timestamp = $this->clock->now()->getTimestamp();
        $touching = FileOperation::attempt(static fn(): bool => touch($path, $timestamp));
        if ($touching->result === false) {
            throw SessionStorageException::touchFailed($path, $touching->warning);
        }
    }

    public function destroy(string $id): void
    {
        $this->removeIfExists($this->path($id));
    }

    public function gc(): void
    {
        if (is_dir($this->dir) === false) {
            return;
        }

        foreach (new FilesystemIterator($this->dir) as $file) {
            /** @var SplFileInfo $file */
            $path = $file->getPathname();

            try {
                $raw = $this->contentsOf($path);
            } catch (SessionStorageException) {
                // The session may still be live.
                continue;
            }

            if ($raw === null) {
                continue;
            }

            $payload = $this->decode($raw);
            if ($payload === null || $this->expired($path, $payload['ttl'])) {
                $this->removeIfExists($path);
            }
        }
    }

    /**
     * @return string|null null when the file does not exist
     *
     * @throws SessionStorageException when the file exists but can't be read
     */
    private function contentsOf(string $path): ?string
    {
        if (is_file($path) === false) {
            return null;
        }

        $reading = FileOperation::attempt(static fn(): string|false => file_get_contents($path));
        $contents = $reading->result;
        if ($contents !== false && $reading->warning === null) {
            return $contents;
        }

        clearstatcache(true, $path);
        if (is_file($path) === false) {
            return null;
        }

        throw SessionStorageException::readFailed($path, $reading->warning);
    }

    private function expired(string $path, int $ttl): bool
    {
        clearstatcache(true, $path);
        $mtime = @filemtime($path);

        return $mtime === false || $mtime + $ttl < $this->clock->now()->getTimestamp();
    }

    /** @return array{ttl: int, data: array<string, mixed>}|null */
    private function decode(string $raw): ?array
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) === false) {
            return null;
        }

        $ttl = $decoded['ttl'] ?? null;
        $data = $decoded['data'] ?? null;
        if (is_int($ttl) === false || is_array($data) === false) {
            return null;
        }

        /** @var array<string, mixed> $data */
        return ['ttl' => $ttl, 'data' => $data];
    }

    private function path(string $id): string
    {
        if (SessionId::tryFrom($id) === null) {
            throw SessionStorageException::invalidId($id);
        }

        // Paths end up in logs, where a live session ID would let a reader take over the session.
        return $this->dir . '/' . hash('sha256', $id);
    }

    private function removeIfExists(string $path): void
    {
        @unlink($path);
    }

    private function ensureDir(): void
    {
        if (is_dir($this->dir)) {
            return;
        }

        $creating = FileOperation::attempt(fn(): bool => mkdir($this->dir, 0700, true));

        if (is_dir($this->dir) === false || is_writable($this->dir) === false) {
            throw SessionStorageException::notWritable($this->dir, $creating->warning);
        }
    }
}
