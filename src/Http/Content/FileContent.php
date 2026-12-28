<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Vestige\Http\Exceptions\UnreadableFileException;

final readonly class FileContent implements ContentInterface
{
    private const string READ_MODE = 'rb';

    /**
     * @throws UnreadableFileException when $path is not a readable file
     */
    public function __construct(
        private string $path,
        private string $contentType,
    ) {
        if (is_file($path) === false || is_readable($path) === false) {
            throw UnreadableFileException::forPath($path);
        }
    }

    public function contentType(): string
    {
        return $this->contentType;
    }

    public function stream(StreamFactoryInterface $streamFactory): StreamInterface
    {
        return $streamFactory->createStreamFromFile($this->path, self::READ_MODE);
    }
}
