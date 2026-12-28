<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

use Vestige\Http\Content\Exceptions\JsonEncodingException;
use Vestige\Http\Content\JsonContent;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

final readonly class JsonResponse extends Response
{
    /**
     * @param array<string, string|list<string>> $headers
     * @throws JsonEncodingException when $data cannot be encoded as JSON
     * @throws ReservedHeaderException when $headers contains Content-Type
     */
    public function __construct(mixed $data, HttpStatus $status = HttpStatus::Ok, array $headers = [])
    {
        $content = new JsonContent($data);

        parent::__construct(status: $status, content: $content, headers: $headers);
    }
}
