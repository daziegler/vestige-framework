<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

interface ContentInterface
{
    public function contentType(): string;

    public function stream(StreamFactoryInterface $streamFactory): StreamInterface;
}
