<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Content\Exceptions;

use JsonException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Content\Exceptions\ContentExceptionInterface;
use Vestige\Http\Content\Exceptions\JsonEncodingException;
use Vestige\Http\Content\Exceptions\UnreadableFileException;
use Vestige\Http\Exceptions\HttpExceptionInterface;

#[CoversClass(JsonEncodingException::class)]
#[CoversClass(UnreadableFileException::class)]
final class ContentExceptionsTest extends TestCase
{
    #[Test]
    public function json_encoding_exception_implements_the_content_and_http_markers(): void
    {
        $exception = JsonEncodingException::from(new JsonException('Inf and NaN cannot be JSON encoded'));

        self::assertInstanceOf(ContentExceptionInterface::class, $exception);
        self::assertInstanceOf(HttpExceptionInterface::class, $exception);
    }

    #[Test]
    public function unreadable_file_exception_implements_the_content_marker(): void
    {
        self::assertInstanceOf(ContentExceptionInterface::class, UnreadableFileException::forPath('/missing'));
    }
}
