<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Response;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\Exceptions\UnexpectedStatusException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response\RedirectResponse;

#[CoversClass(RedirectResponse::class)]
#[CoversClass(UnexpectedStatusException::class)]
#[CoversClass(ReservedHeaderException::class)]
final class RedirectResponseTest extends TestCase
{
    #[Test]
    public function points_to_the_location_with_the_given_status(): void
    {
        $response = new RedirectResponse('/login', HttpStatus::SeeOther);

        self::assertSame(303, $response->getStatusCode());
        self::assertSame('/login', $response->getHeaderLine('Location'));
        self::assertFalse($response->hasHeader('Content-Type'));
        self::assertSame('', (string) $response->getBody());
    }

    #[Test]
    public function rejects_a_status_that_is_not_a_redirection(): void
    {
        $this->expectException(UnexpectedStatusException::class);

        new RedirectResponse('/login', HttpStatus::Ok);
    }

    #[Test]
    public function rejects_a_location_in_the_headers(): void
    {
        $this->expectException(ReservedHeaderException::class);

        new RedirectResponse('/login', HttpStatus::Found, ['location' => '/elsewhere']);
    }
}
