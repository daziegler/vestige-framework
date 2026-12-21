<?php

declare(strict_types=1);

namespace Vestige\Tests\Container;

use League\Container\Container as LeagueContainer;
use League\Container\ReflectionContainer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\NotFoundExceptionInterface;
use Vestige\Container\Container;
use Vestige\Container\Definition;
use Vestige\Container\Exceptions\BindingException;
use Vestige\Tests\Container\Fixtures\DependentService;
use Vestige\Tests\Container\Fixtures\ServiceInterface;
use Vestige\Tests\Container\Fixtures\SimpleService;
use Vestige\Tests\Container\Fixtures\SimpleServiceProvider;

#[CoversClass(Container::class)]
#[CoversClass(Definition::class)]
#[CoversClass(BindingException::class)]
final class ContainerTest extends TestCase
{
    #[Test]
    public function register_resolves_class_by_autowiring(): void
    {
        $container = new Container(new LeagueContainer());
        $container->register(SimpleService::class);

        self::assertInstanceOf(SimpleService::class, $container->get(SimpleService::class));
    }

    #[Test]
    public function register_autowires_constructor_dependencies(): void
    {
        $container = $this->autowiringContainer();
        $dependency = new SimpleService();
        $container->bind(SimpleService::class, $dependency);
        $container->register(DependentService::class);

        self::assertSame($dependency, $container->get(DependentService::class)->dependency);
    }

    #[Test]
    public function register_fails_on_resolution_for_a_non_class(): void
    {
        $container = new Container(new LeagueContainer());
        $container->register('not.a.class');

        $this->expectException(NotFoundExceptionInterface::class);
        $container->get('not.a.class');
    }

    #[Test]
    public function has_reports_registered_ids(): void
    {
        $container = new Container(new LeagueContainer());
        $container->register(SimpleService::class);

        self::assertTrue($container->has(SimpleService::class));
        self::assertFalse($container->has('not.registered'));
    }

    #[Test]
    public function bind_returns_provided_object_instance(): void
    {
        $container = new Container(new LeagueContainer());
        $instance = new SimpleService();
        $container->bind('service', $instance);

        self::assertSame($instance, $container->get('service'));
    }

    #[Test]
    public function shared_definition_returns_same_instance_on_repeat_get(): void
    {
        $container = new Container(new LeagueContainer());
        $container->register(SimpleService::class)->shared();

        $first = $container->get(SimpleService::class);
        $second = $container->get(SimpleService::class);

        self::assertSame($first, $second);
    }

    #[Test]
    public function service_provider_can_register_services_into_container(): void
    {
        $container = new Container(new LeagueContainer());
        new SimpleServiceProvider()->register($container);

        self::assertInstanceOf(SimpleService::class, $container->get(SimpleService::class));
    }

    #[Test]
    public function bind_throws_when_id_is_already_bound(): void
    {
        $container = new Container(new LeagueContainer());
        $container->bind('service', new SimpleService());

        $this->expectException(BindingException::class);
        $container->bind('service', new SimpleService());
    }

    #[Test]
    public function register_throws_when_class_is_already_bound(): void
    {
        $container = new Container(new LeagueContainer());
        $container->bind(SimpleService::class, new SimpleService());

        $this->expectException(BindingException::class);
        $container->register(SimpleService::class);
    }

    #[Test]
    public function binding_an_autowirable_class_is_not_a_duplicate(): void
    {
        $container = $this->autowiringContainer();
        $instance = new SimpleService();

        $container->bind(SimpleService::class, $instance);

        self::assertSame($instance, $container->get(SimpleService::class));
    }

    #[Test]
    public function binding_an_id_to_a_class_autowires_the_class(): void
    {
        $container = $this->autowiringContainer();
        $container->bind(ServiceInterface::class, DependentService::class);

        self::assertInstanceOf(DependentService::class, $container->get(ServiceInterface::class));
    }

    #[Test]
    public function binding_an_id_to_a_class_resolves_through_the_class_binding(): void
    {
        $container = $this->autowiringContainer();
        $instance = new SimpleService();
        $container->bind(SimpleService::class, $instance);
        $container->bind(ServiceInterface::class, SimpleService::class);

        self::assertSame($instance, $container->get(ServiceInterface::class));
    }

    #[Test]
    public function replace_swaps_the_bound_concrete(): void
    {
        $container = new Container(new LeagueContainer());
        $replacement = new SimpleService();
        $container->bind('service', new SimpleService());

        $container->replace('service', $replacement);

        self::assertSame($replacement, $container->get('service'));
    }

    #[Test]
    public function replace_discards_an_already_resolved_shared_instance(): void
    {
        $container = new Container(new LeagueContainer());
        $replacement = new SimpleService();
        $container->bind('service', static fn(): SimpleService => new SimpleService())->shared();
        $container->get('service');

        $container->replace('service', $replacement);

        self::assertSame($replacement, $container->get('service'));
    }

    #[Test]
    public function replacing_a_class_with_its_own_name_autowires_it(): void
    {
        $container = $this->autowiringContainer();
        $dependency = new SimpleService();
        $container->bind(SimpleService::class, $dependency);
        $container->bind(DependentService::class, static fn(): DependentService => new DependentService(new SimpleService()));

        $container->replace(DependentService::class, DependentService::class);

        self::assertSame($dependency, $container->get(DependentService::class)->dependency);
    }

    #[Test]
    public function replace_throws_when_id_is_not_bound(): void
    {
        $container = new Container(new LeagueContainer());

        $this->expectException(BindingException::class);
        $container->replace('service', new SimpleService());
    }

    #[Test]
    public function replace_throws_for_an_autowirable_class_that_is_not_bound(): void
    {
        $container = $this->autowiringContainer();

        $this->expectException(BindingException::class);
        $container->replace(SimpleService::class, new SimpleService());
    }

    private function autowiringContainer(): Container
    {
        $league = new LeagueContainer();
        $league->delegate(new ReflectionContainer());

        return new Container($league);
    }
}
