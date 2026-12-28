<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

final readonly class HtmlContent implements ContentInterface
{
    private const string CONTENT_TYPE = 'text/html; charset=utf-8';

    public function __construct(private string $html) {}

    public function contentType(): string
    {
        return self::CONTENT_TYPE;
    }

    public function stream(StreamFactoryInterface $streamFactory): StreamInterface
    {
        return $streamFactory->createStream($this->html);
    }
}
