<?php

declare(strict_types=1);

namespace Vestige\Tests\Session;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use Vestige\Clock\SystemClock;
use Vestige\Config\Config;
use Vestige\Config\Exceptions\KeyNotFoundException;
use Vestige\Container\Container;
use Vestige\Session\Exceptions\InvalidSessionOptionException;
use Vestige\Session\Options\GarbageCollection;
use Vestige\Session\Options\SessionOptions;
use Vestige\Session\SessionInterface;
use Vestige\Session\SessionMiddleware;
use Vestige\Session\SessionProvider;
use Vestige\Session\SessionProxy;
use Vestige\Session\Storage\FileSessionStorage;
use Vestige\Session\Storage\SessionStorageInterface;
use Vestige\Tests\Clock\Fixtures\FrozenClock;
use Vestige\Tests\Session\Fixtures\TestSessionOptions;

#[CoversClass(SessionProvider::class)]
final class SessionProviderTest extends TestCase
{
    #[Test]
    public function registers_all_session_services(): void
    {
        $container = $this->containerWithSessionOptions(TestSessionOptions::withGarbageCollection(GarbageCollection::oneIn(100)));

        new SessionProvider()->register($container);

        self::assertInstanceOf(SessionProxy::class, $container->get(SessionInterface::class));
        self::assertInstanceOf(FileSessionStorage::class, $container->get(SessionStorageInterface::class));
        self::assertInstanceOf(SystemClock::class, $container->get(ClockInterface::class));
        self::assertInstanceOf(SessionMiddleware::class, $container->get(SessionMiddleware::class));
    }

    #[Test]
    public function binds_the_configured_session_options(): void
    {
        $options = TestSessionOptions::withGarbageCollection(GarbageCollection::oneIn(100));
        $container = $this->containerWithSessionOptions($options);

        new SessionProvider()->register($container);

        self::assertSame($options, $container->get(SessionOptions::class));
    }

    #[Test]
    public function throws_at_registration_when_session_options_are_missing(): void
    {
        $container = new Container();
        $container->bind(Config::class, new Config([]));

        $this->expectException(KeyNotFoundException::class);
        new SessionProvider()->register($container);
    }

    #[Test]
    public function throws_at_registration_when_session_options_are_not_a_session_options_object(): void
    {
        $container = $this->containerWithSessionOptions(['lifetime' => 60]);

        $this->expectException(InvalidSessionOptionException::class);
        new SessionProvider()->register($container);
    }

    #[Test]
    public function existing_clock_binding_wins(): void
    {
        $container = $this->containerWithSessionOptions(TestSessionOptions::withGarbageCollection(GarbageCollection::oneIn(100)));
        $clock = new FrozenClock(new DateTimeImmutable('2026-06-09 12:00:00'));
        $container->bind(ClockInterface::class, $clock);

        new SessionProvider()->register($container);

        self::assertSame($clock, $container->get(ClockInterface::class));
    }

    private function containerWithSessionOptions(mixed $sessionOptions): Container
    {
        $container = new Container();
        $container->bind(Config::class, new Config(['session' => ['options' => $sessionOptions]]));

        return $container;
    }
}
