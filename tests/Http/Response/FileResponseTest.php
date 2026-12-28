<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Content\Exceptions\UnreadableFileException;
use Vestige\Http\Content\FileContent;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\Response\ContentDisposition;
use Vestige\Http\Response\FileResponse;
use Vestige\Tests\Fixtures\UnopenableFiles;
use Vestige\Tests\Fixtures\WithPhpErrorHandler;

#[CoversClass(FileResponse::class)]
#[CoversClass(FileContent::class)]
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
            disposition: ContentDisposition::attachment('hello.txt'),
        );

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/plain', $response->getHeaderLine('Content-Type'));
        self::assertSame($this->path, $response->getBody()->getMetadata('uri'));
        self::assertSame('hello', (string) $response->getBody());
    }

    #[Test]
    public function sets_the_content_length_from_the_file(): void
    {
        $response = new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
        );

        self::assertSame('5', $response->getHeaderLine('Content-Length'));
    }

    /**
     * The file is opened once when the response is built, so a file replaced by rename afterwards
     * still sends the bytes that Content-Length announced.
     */
    #[Test]
    public function keeps_sending_the_measured_file_when_the_path_is_replaced(): void
    {
        $response = new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
        );
        $replacement = $this->path . '.new';
        file_put_contents($replacement, 'a much longer replacement');
        rename($replacement, $this->path);

        self::assertSame('5', $response->getHeaderLine('Content-Length'));
        self::assertSame('hello', (string) $response->getBody());
    }

    #[Test]
    public function rejects_a_content_length_in_the_headers(): void
    {
        $this->expectException(ReservedHeaderException::class);

        new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
            headers: ['content-length' => '1'],
        );
    }

    #[Test]
    public function sets_the_content_disposition(): void
    {
        $response = new FileResponse(
            path: $this->path,
            contentType: 'application/pdf',
            disposition: ContentDisposition::inline('report.pdf'),
        );

        self::assertSame(
            'inline; filename="report.pdf"; filename*=UTF-8\'\'report.pdf',
            $response->getHeaderLine('Content-Disposition'),
        );
    }

    #[Test]
    public function rejects_a_missing_file(): void
    {
        $this->expectException(UnreadableFileException::class);
        $this->expectExceptionMessage('does not exist or is not readable');

        new FileResponse(
            path: $this->path . '.missing',
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
        );
    }

    #[Test]
    public function rejects_a_file_that_cannot_be_opened_with_the_reason_while_php_errors_throw(): void
    {
        $this->expectException(UnreadableFileException::class);
        $this->expectExceptionMessage('could not be opened: fopen(');

        WithPhpErrorHandler::run(static fn(): FileResponse => new FileResponse(
            path: UnopenableFiles::DIRECTORY . '/hello.txt',
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
        ));
    }

    #[Test]
    public function rejects_a_content_disposition_in_the_headers(): void
    {
        $this->expectException(ReservedHeaderException::class);

        new FileResponse(
            path: $this->path,
            contentType: 'text/plain',
            disposition: ContentDisposition::attachment('hello.txt'),
            headers: ['content-disposition' => 'inline'],
        );
    }

    public static function setUpBeforeClass(): void
    {
        UnopenableFiles::register();
    }

    public static function tearDownAfterClass(): void
    {
        UnopenableFiles::unregister();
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
