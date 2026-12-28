<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Content\Exceptions\JsonEncodingException;
use Vestige\Http\Content\JsonContent;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response\JsonResponse;

#[CoversClass(JsonResponse::class)]
#[CoversClass(JsonContent::class)]
#[CoversClass(JsonEncodingException::class)]
final class JsonResponseTest extends TestCase
{
    #[Test]
    public function encodes_the_data_as_json_with_status_200(): void
    {
        $response = new JsonResponse(['id' => 42, 'path' => '/a/b']);

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/json', $response->getHeaderLine('Content-Type'));
        self::assertSame('{"id":42,"path":"/a/b"}', (string) $response->getBody());
    }

    #[Test]
    public function uses_the_given_status(): void
    {
        $response = new JsonResponse(['error' => 'name is required'], HttpStatus::UnprocessableContent);

        self::assertSame(422, $response->getStatusCode());
    }

    #[Test]
    public function rejects_data_that_cannot_be_encoded(): void
    {
        $this->expectException(JsonEncodingException::class);

        new JsonResponse(['value' => NAN]);
    }
}
