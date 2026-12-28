<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Error\Fixtures;

use RuntimeException;
use Vestige\Http\Exceptions\HttpStatusExceptionInterface;
use Vestige\Http\HttpStatus;

/**
 * Implements the interface directly instead of extending HttpException, so nothing stops it from returning a status
 * that is not an error.
 */
final class NonErrorStatusException extends RuntimeException implements HttpStatusExceptionInterface
{
    public function getStatusCode(): HttpStatus
    {
        return HttpStatus::SeeOther;
    }

    /** @return array<string, string> */
    public function getHeaders(): array
    {
        return ['Location' => '/elsewhere'];
    }
}
