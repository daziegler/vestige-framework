<?php

declare(strict_types=1);

namespace Vestige\Tests\Http;

use Closure;
use Nyholm\Psr7\Stream;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;
use Vestige\Http\Response\EmptyResponse;
use Vestige\Http\Response\HtmlResponse;

#[CoversClass(Response::class)]
#[CoversClass(ReservedHeaderException::class)]
final class ResponseTest extends TestCase
{
    #[Test]
    public function builds_a_response_from_status_content_and_headers(): void
    {
        $response = new HtmlResponse('<p>Hi</p>', HttpStatus::Ok, ['X-Trace' => 'abc']);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('OK', $response->getReasonPhrase());
        self::assertSame('1.1', $response->getProtocolVersion());
        self::assertSame(
            ['X-Trace' => ['abc'], 'Content-Type' => ['text/html; charset=utf-8']],
            $response->getHeaders(),
        );
        self::assertTrue($response->hasHeader('x-trace'));
        self::assertSame(['abc'], $response->getHeader('X-Trace'));
        self::assertSame('text/html; charset=utf-8', $response->getHeaderLine('Content-Type'));
        self::assertSame('<p>Hi</p>', (string) $response->getBody());
    }

    #[Test]
    public function has_no_content_type_and_an_empty_body_without_content(): void
    {
        $response = new EmptyResponse(HttpStatus::NoContent);

        self::assertFalse($response->hasHeader('Content-Type'));
        self::assertSame('', (string) $response->getBody());
    }

    #[Test]
    public function takes_the_reason_phrase_from_http_status(): void
    {
        $response = new EmptyResponse(HttpStatus::ContentTooLarge);

        self::assertSame('Content Too Large', $response->getReasonPhrase());
    }

    #[Test]
    #[DataProvider('contentTypeHeaderNames')]
    public function rejects_a_content_type_in_the_headers(string $headerName): void
    {
        $this->expectException(ReservedHeaderException::class);

        new HtmlResponse('', HttpStatus::Ok, [$headerName => 'text/plain']);
    }

    /** @return iterable<string, array{string}> */
    public static function contentTypeHeaderNames(): iterable
    {
        yield 'canonical' => ['Content-Type'];
        yield 'lower case' => ['content-type'];
    }

    /**
     * @param Closure(HtmlResponse): ResponseInterface $change
     * @param Closure(ResponseInterface): bool $isApplied
     */
    #[Test]
    #[DataProvider('changes')]
    public function with_methods_return_a_changed_copy_and_keep_the_original(Closure $change, Closure $isApplied): void
    {
        $original = new HtmlResponse('body', HttpStatus::Ok, ['X-Existing' => 'yes']);

        $changed = $change($original);

        self::assertInstanceOf(HtmlResponse::class, $changed);
        self::assertTrue($isApplied($changed));
        self::assertFalse($isApplied($original));
    }

    /** @return iterable<string, array{Closure(HtmlResponse): ResponseInterface, Closure(ResponseInterface): bool}> */
    public static function changes(): iterable
    {
        yield 'withStatus' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withStatus(404),
            static fn(ResponseInterface $response): bool => $response->getStatusCode() === 404,
        ];
        yield 'withProtocolVersion' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withProtocolVersion('2'),
            static fn(ResponseInterface $response): bool => $response->getProtocolVersion() === '2',
        ];
        yield 'withHeader' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withHeader('X-New', 'value'),
            static fn(ResponseInterface $response): bool => $response->getHeaderLine('X-New') === 'value',
        ];
        yield 'withAddedHeader' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withAddedHeader('X-Existing', 'more'),
            static fn(ResponseInterface $response): bool => $response->getHeader('X-Existing') === ['yes', 'more'],
        ];
        yield 'withoutHeader' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withoutHeader('X-Existing'),
            static fn(ResponseInterface $response): bool => $response->hasHeader('X-Existing') === false,
        ];
        yield 'withBody' => [
            static fn(HtmlResponse $response): ResponseInterface => $response->withBody(Stream::create('other')),
            static fn(ResponseInterface $response): bool => (string) $response->getBody() === 'other',
        ];
    }
}
