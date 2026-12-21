<?php

declare(strict_types=1);

namespace Vestige\Container;

use Psr\Container\ContainerInterface as PsrContainerInterface;
use Vestige\Container\Exceptions\BindingException;

interface ContainerInterface extends PsrContainerInterface
{
    /**
     * @template T of object
     * @param class-string<T>|string $id
     * @return ($id is class-string<T> ? T : mixed)
     */
    public function get(string $id): mixed;

    /**
     * @param class-string $class
     * @throws BindingException when $class is already bound or can't be instantiated
     */
    public function register(string $class): void;

    /**
     * @throws BindingException when $id is already bound, or is bound to itself and can't be instantiated
     */
    public function bind(string $id, string|object|callable $concrete): void;

    /**
     * @throws BindingException when $id is not bound, or is replaced with itself and can't be instantiated
     */
    public function replace(string $id, string|object|callable $concrete): void;
}
