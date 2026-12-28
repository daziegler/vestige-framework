<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Vestige\Filesystem\FileOperation;
use Vestige\Http\Content\Exceptions\UnreadableFileException;

final readonly class FileContent implements ContentInterface
{
    private const string READ_MODE = 'rb';

    /** @var resource */
    private mixed $handle;

    private int $sizeInBytes;

    /**
     * Opens the file once: the size and the streamed bytes come from the same handle.
     *
     * @throws UnreadableFileException when $path is not a readable file
     */
    public function __construct(string $path, private string $contentType)
    {
        $handle = false;
        $reason = null;
        if (is_file($path) && is_readable($path)) {
            $opening = FileOperation::attempt(static fn() => fopen($path, self::READ_MODE));
            $handle = $opening->result;
            $reason = $opening->warning;
        }

        $stat = false;
        if ($handle !== false) {
            $stat = fstat($handle);
        }

        if ($handle === false || $stat === false) {
            throw UnreadableFileException::forPath($path, $reason);
        }

        $this->handle = $handle;
        $this->sizeInBytes = $stat['size'];
    }

    public function contentType(): string
    {
        return $this->contentType;
    }

    public function sizeInBytes(): int
    {
        return $this->sizeInBytes;
    }

    public function stream(StreamFactoryInterface $streamFactory): StreamInterface
    {
        return $streamFactory->createStreamFromResource($this->handle);
    }
}
