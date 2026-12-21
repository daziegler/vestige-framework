<?php

declare(strict_types=1);

namespace Vestige\Container;

use League\Container\Container as LeagueContainer;
use League\Container\Definition\DefinitionInterface as LeagueDefinitionInterface;
use League\Container\Exception\NotFoundException;
use League\Container\ReflectionContainer;
use Vestige\Container\Exceptions\BindingException;

final readonly class Container implements ContainerInterface
{
    private ReflectionContainer $autowirer;

    public function __construct(private LeagueContainer $delegate)
    {
        $this->autowirer = new ReflectionContainer(mode: ReflectionContainer::AUTO_WIRING);
        $this->autowirer->setContainer($delegate);
    }

    public function get(string $id): mixed
    {
        return $this->delegate->get($id);
    }

    public function has(string $id): bool
    {
        return $this->delegate->has($id);
    }

    public function register(string $class): DefinitionInterface
    {
        return $this->bind($class, $class);
    }

    public function bind(string $id, string|object|callable $concrete): DefinitionInterface
    {
        if ($this->definitionFor($id) !== null) {
            throw BindingException::alreadyBound($id);
        }

        $leagueDefinition = $this->delegate->add($id, $this->autowired($id, $concrete));

        return new Definition($leagueDefinition);
    }

    public function replace(string $id, string|object|callable $concrete): DefinitionInterface
    {
        $leagueDefinition = $this->definitionFor($id);
        if ($leagueDefinition === null) {
            throw BindingException::notBound($id);
        }

        $leagueDefinition->setConcrete($this->autowired($id, $concrete));

        return new Definition($leagueDefinition);
    }

    /**
     * Not has(): that also asks the reflection delegate, which claims every existing class.
     */
    private function definitionFor(string $id): ?LeagueDefinitionInterface
    {
        try {
            return $this->delegate->extend($id);
        } catch (NotFoundException) {
            return null;
        }
    }

    /**
     * League builds a class bound to its own id without autowiring.
     */
    private function autowired(string $id, string|object|callable $concrete): string|object|callable
    {
        if ($concrete !== $id) {
            return $concrete;
        }

        return fn(): mixed => $this->autowirer->get($concrete);
    }
}
