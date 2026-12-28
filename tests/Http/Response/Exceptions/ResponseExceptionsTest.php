<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response\Exceptions;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Exceptions\HttpExceptionInterface;
use Vestige\Http\Response\Exceptions\InvalidContentDispositionException;
use Vestige\Http\Response\Exceptions\ResponseExceptionInterface;

#[CoversClass(InvalidContentDispositionException::class)]
final class ResponseExceptionsTest extends TestCase
{
    #[Test]
    public function invalid_content_disposition_exception_implements_the_response_and_http_markers(): void
    {
        $exception = InvalidContentDispositionException::emptyFileName();

        self::assertInstanceOf(ResponseExceptionInterface::class, $exception);
        self::assertInstanceOf(HttpExceptionInterface::class, $exception);
    }
}
