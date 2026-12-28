<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

use Vestige\Http\Exceptions\ReservedHeaderException;
use Vestige\Http\Exceptions\UnexpectedStatusException;
use Vestige\Http\HttpStatus;
use Vestige\Http\Response;

final readonly class RedirectResponse extends Response
{
    private const string LOCATION_HEADER = 'Location';

    /**
     * @param array<string, string|list<string>> $headers
     * @throws UnexpectedStatusException when $status is not 3xx
     * @throws ReservedHeaderException when $headers contains Location or Content-Type
     */
    public function __construct(string $location, HttpStatus $status, array $headers = [])
    {
        if ($status->isRedirection() === false) {
            throw UnexpectedStatusException::notARedirection($status);
        }

        if (self::containsHeader($headers, self::LOCATION_HEADER)) {
            throw ReservedHeaderException::location();
        }

        $headers[self::LOCATION_HEADER] = $location;

        parent::__construct(status: $status, content: null, headers: $headers);
    }
}
