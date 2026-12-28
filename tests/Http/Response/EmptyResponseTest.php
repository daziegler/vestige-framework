<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response\EmptyResponse;

#[CoversClass(EmptyResponse::class)]
final class EmptyResponseTest extends TestCase
{
    #[Test]
    public function has_the_status_and_no_body(): void
    {
        $response = new EmptyResponse(HttpStatus::NoContent);

        self::assertSame(204, $response->getStatusCode());
        self::assertFalse($response->hasHeader('Content-Type'));
        self::assertSame('', (string) $response->getBody());
    }
}
