<?php

declare(strict_types=1);

namespace Vestige\Http\Routing\Exceptions;

use LogicException;
use Vestige\Http\Routing\DispatchResultInterface;

final class UnknownDispatchResultException extends LogicException implements RoutingExceptionInterface
{
    public static function forResult(DispatchResultInterface $result): self
    {
        return new self(sprintf('Unhandled dispatch result type: %s', $result::class));
    }

    public static function fromFastRoute(): self
    {
        return new self('Unexpected FastRoute dispatcher result.');
    }
}
