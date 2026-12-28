<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Content\FileContent;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\Exceptions\UnreadableFileException;
use Vestige\Http\Response\ContentDisposition;
use Vestige\Http\Response\FileResponse;

#[CoversClass(FileResponse::class)]
#[CoversClass(FileContent::class)]
#[CoversClass(ContentDisposition::class)]
#[CoversClass(UnreadableFileException::class)]
#[CoversClass(ReservedHeaderException::class)]
final class FileResponseTest extends TestCase
{
    private string $path;

    #[Test]
    public function streams_the_file_with_its_content_type(): void
    {
        $response = new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::Attachment,
            fileName: 'hello.txt',
        );

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/plain', $response->getHeaderLine('Content-Type'));
        self::assertSame($this->path, $response->getBody()->getMetadata('uri'));
        self::assertSame('hello', (string) $response->getBody());
    }

    #[Test]
    #[DataProvider('dispositions')]
    public function sets_the_content_disposition(ContentDisposition $disposition, string $fileName, string $expected): void
    {
        $response = new FileResponse(
            path: $this->path,
            contentType: 'application/pdf',
            disposition: $disposition,
            fileName: $fileName,
        );

        self::assertSame($expected, $response->getHeaderLine('Content-Disposition'));
    }

    /** @return iterable<string, array{ContentDisposition, string, string}> */
    public static function dispositions(): iterable
    {
        yield 'attachment' => [
            ContentDisposition::Attachment,
            'report.pdf',
            'attachment; filename="report.pdf"; filename*=UTF-8\'\'report.pdf',
        ];
        yield 'inline' => [
            ContentDisposition::Inline,
            'report.pdf',
            'inline; filename="report.pdf"; filename*=UTF-8\'\'report.pdf',
        ];
        yield 'non-ascii and quotes' => [
            ContentDisposition::Attachment,
            'Überblick "Q1".pdf',
            'attachment; filename="__berblick _Q1_.pdf"; filename*=UTF-8\'\'%C3%9Cberblick%20%22Q1%22.pdf',
        ];
        yield 'line break' => [
            ContentDisposition::Attachment,
            "a\r\nb.pdf",
            'attachment; filename="a__b.pdf"; filename*=UTF-8\'\'a%0D%0Ab.pdf',
        ];
    }

    #[Test]
    public function rejects_a_missing_file(): void
    {
        $this->expectException(UnreadableFileException::class);

        new FileResponse(
            path: $this->path . '.missing',
            contentType: 'text/plain',
            disposition: ContentDisposition::Attachment,
            fileName: 'hello.txt',
        );
    }

    #[Test]
    public function rejects_a_content_disposition_in_the_headers(): void
    {
        $this->expectException(ReservedHeaderException::class);

        new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::Attachment,
            fileName: 'hello.txt',
            headers: ['content-disposition' => 'inline'],
        );
    }

    protected function setUp(): void
    {
        $this->path = sys_get_temp_dir() . '/vestige-file-' . bin2hex(random_bytes(4));
        file_put_contents($this->path, 'hello');
    }

    protected function tearDown(): void
    {
        unlink($this->path);
    }
}
