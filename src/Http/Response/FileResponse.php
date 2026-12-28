<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

use Vestige\Http\Content\FileContent;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\Exceptions\UnreadableFileException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

final readonly class FileResponse extends Response
{
    private const string CONTENT_DISPOSITION_HEADER = 'Content-Disposition';

    /**
     * @param array<string, string|list<string>> $headers
     * @throws UnreadableFileException when $path is not a readable file
     * @throws ReservedHeaderException when $headers contains Content-Type or Content-Disposition
     */
    public function __construct(
        string $path,
        string $contentType,
        ContentDisposition $disposition,
        string $fileName,
        HttpStatus $status = HttpStatus::Ok,
        array $headers = [],
    ) {
        if (self::containsHeader($headers, self::CONTENT_DISPOSITION_HEADER)) {
            throw ReservedHeaderException::contentDisposition();
        }

        $headers[self::CONTENT_DISPOSITION_HEADER] = $disposition->headerValue($fileName);
        $content = new FileContent($path, $contentType);

        parent::__construct(status: $status, content: $content, headers: $headers);
    }
}
