<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

final readonly class HtmlContent implements ContentInterface
{
    private const string CONTENT_TYPE = 'text/html; charset=utf-8';

    public function __construct(private string $html) {}

    public function contentType(): string
    {
        return self::CONTENT_TYPE;
    }

    public function body(): string
    {
        return $this->html;
    }
}
