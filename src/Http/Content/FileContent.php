<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Vestige\Http\Exceptions\UnreadableFileException;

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
        if (is_file($path) === false || is_readable($path) === false) {
            throw UnreadableFileException::forPath($path);
        }

        $handle = fopen($path, self::READ_MODE);
        if ($handle === false) {
            throw UnreadableFileException::forPath($path);
        }

        $stat = fstat($handle);
        if ($stat === false) {
            throw UnreadableFileException::forPath($path);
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
