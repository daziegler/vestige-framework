<?php

declare(strict_types=1);

namespace Vestige\Container;

use League\Container\Container as LeagueContainer;
use League\Container\Definition\DefinitionInterface as LeagueDefinitionInterface;
use League\Container\Exception\NotFoundException;
use League\Container\ReflectionContainer;
use ReflectionClass;
use Vestige\Container\Exceptions\BindingException;

final readonly class Container implements ContainerInterface
{
    private const int REFLECTION_MODE = ReflectionContainer::AUTO_WIRING;

    private LeagueContainer $leagueContainer;
    private ReflectionContainer $autowirer;

    public function __construct()
    {
        $this->leagueContainer = new LeagueContainer(defaultToShared: true);
        $this->leagueContainer->delegate(new ReflectionContainer(cacheResolutions: true, mode: self::REFLECTION_MODE));

        $this->autowirer = new ReflectionContainer(cacheResolutions: false, mode: self::REFLECTION_MODE);
        $this->autowirer->setContainer($this->leagueContainer);
    }

    public function get(string $id): mixed
    {
        return $this->leagueContainer->get($id);
    }

    public function has(string $id): bool
    {
        return $this->leagueContainer->has($id);
    }

    public function register(string $class): void
    {
        $this->bind($class, $class);
    }

    public function bind(string $id, string|object|callable $concrete): void
    {
        if ($this->definitionFor($id) !== null) {
            throw BindingException::alreadyBound($id);
        }

        $this->leagueContainer->add($id, $this->autowired($id, $concrete));
    }

    public function replace(string $id, string|object|callable $concrete): void
    {
        $leagueDefinition = $this->definitionFor($id);
        if ($leagueDefinition === null) {
            throw BindingException::notBound($id);
        }

        $leagueDefinition->setConcrete($this->autowired($id, $concrete));
    }

    /**
     * Not has(): that also asks the reflection delegate, which claims every existing class.
     */
    private function definitionFor(string $id): ?LeagueDefinitionInterface
    {
        try {
            return $this->leagueContainer->extend($id);
        } catch (NotFoundException) {
            return null;
        }
    }

    /**
     * League builds a class bound to its own id without autowiring. The autowirer doesn't cache, so a replaced
     * binding builds a fresh instance.
     */
    private function autowired(string $id, string|object|callable $concrete): string|object|callable
    {
        if ($concrete !== $id) {
            return $concrete;
        }

        $this->assertInstantiable($concrete);

        return fn(): mixed => $this->autowirer->get($concrete);
    }

    private function assertInstantiable(string $class): void
    {
        if (class_exists($class) === false) {
            throw BindingException::notInstantiable($class);
        }

        $reflection = new ReflectionClass($class);
        if ($reflection->isInstantiable() === false) {
            throw BindingException::notInstantiable($class);
        }
    }
}
