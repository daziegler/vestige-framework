<?php

declare(strict_types=1);

namespace Vestige\Container\Exceptions;

use LogicException;
use Psr\Container\ContainerExceptionInterface;

final class BindingException extends LogicException implements ContainerExceptionInterface
{
    public static function alreadyBound(string $id): self
    {
        return new self(sprintf('%s is already bound. Use replace() to override it.', $id));
    }

    public static function notBound(string $id): self
    {
        return new self(sprintf(
            '%s is not bound, so there is nothing to replace. Replace the id its consumers resolve, or bind() it to define it.',
            $id,
        ));
    }

    public static function notInstantiable(string $class): self
    {
        return new self(sprintf(
            '%s is not an instantiable class, so it cannot be bound to itself. Bind it to a class or a closure.',
            $class,
        ));
    }
}
