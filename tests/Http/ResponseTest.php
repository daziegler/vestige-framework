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
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

#[CoversClass(Response::class)]
final class ResponseTest extends TestCase
{
    #[Test]
    public function builds_a_response_from_status_headers_and_body(): void
    {
        $response = new Response(HttpStatus::Ok, ['Content-Type' => 'text/plain'], 'Hello');

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('OK', $response->getReasonPhrase());
        self::assertSame('1.1', $response->getProtocolVersion());
        self::assertSame(['Content-Type' => ['text/plain']], $response->getHeaders());
        self::assertTrue($response->hasHeader('content-type'));
        self::assertSame(['text/plain'], $response->getHeader('Content-Type'));
        self::assertSame('text/plain', $response->getHeaderLine('Content-Type'));
        self::assertSame('Hello', (string) $response->getBody());
    }

    #[Test]
    public function defaults_to_no_headers_and_an_empty_body(): void
    {
        $response = new Response(HttpStatus::NoContent);

        self::assertSame([], $response->getHeaders());
        self::assertSame('', (string) $response->getBody());
    }

    #[Test]
    public function takes_the_reason_phrase_from_http_status(): void
    {
        $response = new Response(HttpStatus::ContentTooLarge);

        self::assertSame('Content Too Large', $response->getReasonPhrase());
    }

    /**
     * @param Closure(Response): ResponseInterface $change
     * @param Closure(ResponseInterface): bool $isApplied
     */
    #[Test]
    #[DataProvider('changes')]
    public function with_methods_return_a_changed_response_and_keep_the_original(Closure $change, Closure $isApplied): void
    {
        $original = new Response(HttpStatus::Ok, ['X-Existing' => 'yes'], 'body');

        $changed = $change($original);

        self::assertInstanceOf(Response::class, $changed);
        self::assertTrue($isApplied($changed));
        self::assertFalse($isApplied($original));
    }

    /** @return iterable<string, array{Closure(Response): ResponseInterface, Closure(ResponseInterface): bool}> */
    public static function changes(): iterable
    {
        yield 'withStatus' => [
            static fn(Response $response): ResponseInterface => $response->withStatus(404),
            static fn(ResponseInterface $response): bool => $response->getStatusCode() === 404,
        ];
        yield 'withProtocolVersion' => [
            static fn(Response $response): ResponseInterface => $response->withProtocolVersion('2'),
            static fn(ResponseInterface $response): bool => $response->getProtocolVersion() === '2',
        ];
        yield 'withHeader' => [
            static fn(Response $response): ResponseInterface => $response->withHeader('X-New', 'value'),
            static fn(ResponseInterface $response): bool => $response->getHeaderLine('X-New') === 'value',
        ];
        yield 'withAddedHeader' => [
            static fn(Response $response): ResponseInterface => $response->withAddedHeader('X-Existing', 'more'),
            static fn(ResponseInterface $response): bool => $response->getHeader('X-Existing') === ['yes', 'more'],
        ];
        yield 'withoutHeader' => [
            static fn(Response $response): ResponseInterface => $response->withoutHeader('X-Existing'),
            static fn(ResponseInterface $response): bool => $response->hasHeader('X-Existing') === false,
        ];
        yield 'withBody' => [
            static fn(Response $response): ResponseInterface => $response->withBody(Stream::create('other')),
            static fn(ResponseInterface $response): bool => (string) $response->getBody() === 'other',
        ];
    }
}
