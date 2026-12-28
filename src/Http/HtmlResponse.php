<?php

declare(strict_types=1);

namespace Vestige\Http;

use Vestige\Http\Content\HtmlContent;
use Vestige\Http\Exceptions\ReservedHeaderException;

final readonly class HtmlResponse extends Response
{
    /**
     * @param array<string, string|list<string>> $headers
     * @throws ReservedHeaderException when $headers contains Content-Type
     */
    public function __construct(string $html, HttpStatus $status = HttpStatus::Ok, array $headers = [])
    {
        $content = new HtmlContent($html);

        parent::__construct(status: $status, content: $content, headers: $headers);
    }
}
