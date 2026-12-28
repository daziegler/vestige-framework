<?php

declare(strict_types=1);

namespace Vestige\Session;

use Psr\Clock\ClockInterface;
use Vestige\Clock\SystemClock;
use Vestige\Config\Config;
use Vestige\Config\Exceptions\KeyNotFoundException;
use Vestige\Container\ContainerInterface;
use Vestige\Container\ServiceProviderInterface;
use Vestige\Session\Exceptions\InvalidSessionOptionException;
use Vestige\Session\Options\SessionOptions;
use Vestige\Session\Storage\FileSessionStorage;
use Vestige\Session\Storage\SessionStorageInterface;

final class SessionProvider implements ServiceProviderInterface
{
    private const string OPTIONS_KEY = 'session.options';

    /**
     * @throws KeyNotFoundException when the config has no session.options
     * @throws InvalidSessionOptionException when session.options is not a SessionOptions
     */
    public function register(ContainerInterface $container): void
    {
        $container->bind(SessionOptions::class, $this->configuredOptions($container->get(Config::class)));

        $container->bind(SessionContext::class, static function (): SessionContext {
            return new SessionContext();
        });

        $container->bind(SessionInterface::class, static function () use ($container): SessionInterface {
            return new SessionProxy($container->get(SessionContext::class));
        });

        if ($container->has(ClockInterface::class) === false) {
            $container->bind(ClockInterface::class, static function (): ClockInterface {
                return new SystemClock();
            });
        }

        $container->bind(SessionStorageInterface::class, static function () use ($container): SessionStorageInterface {
            $options = $container->get(SessionOptions::class);

            return new FileSessionStorage($options->storageDir, $container->get(ClockInterface::class));
        });

        $container->bind(SessionMiddleware::class, static function () use ($container): SessionMiddleware {
            return new SessionMiddleware(
                $container->get(SessionStorageInterface::class),
                $container->get(SessionContext::class),
                $container->get(SessionOptions::class),
            );
        });
    }

    private function configuredOptions(Config $config): SessionOptions
    {
        $options = $config->get(self::OPTIONS_KEY);
        if ($options instanceof SessionOptions) {
            return $options;
        }

        throw InvalidSessionOptionException::forKey(self::OPTIONS_KEY, SessionOptions::class, $options);
    }
}
