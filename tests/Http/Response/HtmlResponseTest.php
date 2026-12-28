<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Content\HtmlContent;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response\HtmlResponse;

#[CoversClass(HtmlResponse::class)]
#[CoversClass(HtmlContent::class)]
final class HtmlResponseTest extends TestCase
{
    #[Test]
    public function sends_the_html_with_status_200(): void
    {
        $response = new HtmlResponse('<h1>Hello</h1>');

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/html; charset=utf-8', $response->getHeaderLine('Content-Type'));
        self::assertSame('<h1>Hello</h1>', (string) $response->getBody());
    }

    #[Test]
    public function uses_the_given_status(): void
    {
        $response = new HtmlResponse('<h1>Gone</h1>', HttpStatus::Gone);

        self::assertSame(410, $response->getStatusCode());
    }
}
