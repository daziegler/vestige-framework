<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Response\ContentDisposition;
use Vestige\Http\Response\Exceptions\InvalidContentDispositionException;

#[CoversClass(ContentDisposition::class)]
#[CoversClass(InvalidContentDispositionException::class)]
final class ContentDispositionTest extends TestCase
{
    #[Test]
    #[DataProvider('headerValues')]
    public function builds_the_header_value(ContentDisposition $disposition, string $expected): void
    {
        self::assertSame($expected, $disposition->headerValue());
    }

    /** @return iterable<string, array{ContentDisposition, string}> */
    public static function headerValues(): iterable
    {
        yield 'attachment' => [
            ContentDisposition::attachment('report.pdf'),
            'attachment; filename="report.pdf"; filename*=UTF-8\'\'report.pdf',
        ];
        yield 'inline' => [
            ContentDisposition::inline('report.pdf'),
            'inline; filename="report.pdf"; filename*=UTF-8\'\'report.pdf',
        ];
        yield 'non-ascii and quotes' => [
            ContentDisposition::attachment('Überblick "Q1".pdf'),
            'attachment; filename="__berblick _Q1_.pdf"; filename*=UTF-8\'\'%C3%9Cberblick%20%22Q1%22.pdf',
        ];
        yield 'line break' => [
            ContentDisposition::attachment("a\r\nb.pdf"),
            'attachment; filename="a__b.pdf"; filename*=UTF-8\'\'a%0D%0Ab.pdf',
        ];
    }

    /**
     * @param Closure(): ContentDisposition $build
     */
    #[Test]
    #[DataProvider('emptyFileNames')]
    public function rejects_an_empty_file_name(Closure $build): void
    {
        $this->expectException(InvalidContentDispositionException::class);

        $build();
    }

    /** @return iterable<string, array{Closure(): ContentDisposition}> */
    public static function emptyFileNames(): iterable
    {
        yield 'attachment' => [static fn(): ContentDisposition => ContentDisposition::attachment('')];
        yield 'inline' => [static fn(): ContentDisposition => ContentDisposition::inline('')];
    }
}
