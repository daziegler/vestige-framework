<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Exceptions;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Exceptions\ConflictException;
use Vestige\Http\Exceptions\ForbiddenException;
use Vestige\Http\Exceptions\HeadersAlreadySentException;
use Vestige\Http\Exceptions\HttpException;
use Vestige\Http\Exceptions\HttpExceptionInterface;
use Vestige\Http\Exceptions\HttpStatusExceptionInterface;
use Vestige\Http\Exceptions\InvalidRouteException;
use Vestige\Http\Exceptions\MethodNotAllowedException;
use Vestige\Http\Exceptions\NotFoundException;
use Vestige\Http\Exceptions\UnauthorizedException;
use Vestige\Http\Exceptions\UnexpectedStatusException;
use Vestige\Http\Exceptions\UnprocessableContentException;
use Vestige\Http\HttpMethod;
use Vestige\Http\HttpStatus;

#[CoversClass(HttpException::class)]
#[CoversClass(InvalidRouteException::class)]
#[CoversClass(HeadersAlreadySentException::class)]
#[CoversClass(UnexpectedStatusException::class)]
#[CoversClass(NotFoundException::class)]
#[CoversClass(MethodNotAllowedException::class)]
#[CoversClass(UnauthorizedException::class)]
#[CoversClass(ForbiddenException::class)]
#[CoversClass(ConflictException::class)]
#[CoversClass(UnprocessableContentException::class)]
final class HttpExceptionTest extends TestCase
{
    #[Test]
    public function status_exceptions_implement_the_status_interface_and_the_marker(): void
    {
        $exception = new NotFoundException();

        self::assertInstanceOf(HttpStatusExceptionInterface::class, $exception);
        self::assertInstanceOf(HttpExceptionInterface::class, $exception);
    }

    #[Test]
    public function rejects_a_status_that_is_not_an_error(): void
    {
        $this->expectException(UnexpectedStatusException::class);

        new class (HttpStatus::Ok, null, null, []) extends HttpException {};
    }

    #[Test]
    public function invalid_route_exception_implements_the_marker(): void
    {
        self::assertInstanceOf(HttpExceptionInterface::class, InvalidRouteException::forNonController('NotAController'));
    }

    #[Test]
    public function headers_already_sent_exception_implements_the_marker(): void
    {
        self::assertInstanceOf(HttpExceptionInterface::class, HeadersAlreadySentException::create());
    }

    #[Test]
    public function not_found_exception_has_status_404(): void
    {
        $exception = new NotFoundException();

        self::assertSame(HttpStatus::NotFound, $exception->getStatusCode());
    }

    #[Test]
    public function unauthorized_exception_has_status_401(): void
    {
        self::assertSame(HttpStatus::Unauthorized, (new UnauthorizedException())->getStatusCode());
    }

    #[Test]
    public function forbidden_exception_has_status_403(): void
    {
        self::assertSame(HttpStatus::Forbidden, (new ForbiddenException())->getStatusCode());
    }

    #[Test]
    public function conflict_exception_has_status_409(): void
    {
        self::assertSame(HttpStatus::Conflict, (new ConflictException())->getStatusCode());
    }

    #[Test]
    public function unprocessable_content_exception_has_status_422(): void
    {
        self::assertSame(HttpStatus::UnprocessableContent, (new UnprocessableContentException())->getStatusCode());
    }

    #[Test]
    public function method_not_allowed_exception_has_status_405(): void
    {
        $exception = new MethodNotAllowedException([HttpMethod::Get]);

        self::assertSame(HttpStatus::MethodNotAllowed, $exception->getStatusCode());
    }

    #[Test]
    public function default_message_is_status_reason_phrase(): void
    {
        $exception = new NotFoundException();

        self::assertSame('Not Found', $exception->getMessage());
    }

    #[Test]
    public function custom_message_overrides_default(): void
    {
        $exception = new NotFoundException('User not found');

        self::assertSame('User not found', $exception->getMessage());
    }

    #[Test]
    public function exception_code_matches_status_value(): void
    {
        $exception = new NotFoundException();

        self::assertSame(404, $exception->getCode());
    }

    #[Test]
    public function headers_default_to_empty(): void
    {
        $exception = new NotFoundException();

        self::assertSame([], $exception->getHeaders());
    }

    #[Test]
    public function custom_headers_are_returned(): void
    {
        $exception = new NotFoundException(headers: ['X-Custom' => 'value']);

        self::assertSame(['X-Custom' => 'value'], $exception->getHeaders());
    }

    #[Test]
    public function method_not_allowed_builds_allow_header_from_methods(): void
    {
        $exception = new MethodNotAllowedException([HttpMethod::Get, HttpMethod::Post]);

        self::assertSame(['Allow' => 'GET, POST'], $exception->getHeaders());
    }
}
