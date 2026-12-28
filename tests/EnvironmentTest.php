<?php

declare(strict_types=1);

namespace Vestige\Tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Environment;
use Vestige\Exceptions\EnvironmentException;
use Vestige\Tests\Fixtures\AppEnvSnapshot;

#[CoversClass(Environment::class)]
#[CoversClass(EnvironmentException::class)]
final class EnvironmentTest extends TestCase
{
    private AppEnvSnapshot $appEnvSnapshot;

    #[Test]
    public function cases_have_expected_string_values(): void
    {
        self::assertSame('development', Environment::Development->value);
        self::assertSame('production', Environment::Production->value);
        self::assertSame('testing', Environment::Testing->value);
    }

    #[Test]
    public function from_globals_reads_app_env(): void
    {
        $_ENV['APP_ENV'] = 'development';

        self::assertSame(Environment::Development, Environment::fromGlobals());
    }

    #[Test]
    public function from_globals_reads_server_when_env_lacks_app_env(): void
    {
        $_SERVER['APP_ENV'] = 'development';

        self::assertSame(Environment::Development, Environment::fromGlobals());
    }

    #[Test]
    public function from_globals_reads_the_process_environment_last(): void
    {
        putenv('APP_ENV=development');

        self::assertSame(Environment::Development, Environment::fromGlobals());
    }

    #[Test]
    public function from_globals_prefers_env_over_server(): void
    {
        $_ENV['APP_ENV'] = 'testing';
        $_SERVER['APP_ENV'] = 'development';

        self::assertSame(Environment::Testing, Environment::fromGlobals());
    }

    #[Test]
    public function from_globals_throws_when_unset(): void
    {
        $this->expectException(EnvironmentException::class);
        Environment::fromGlobals();
    }

    #[Test]
    public function from_globals_throws_for_unknown_values(): void
    {
        $_ENV['APP_ENV'] = 'staging';

        $this->expectException(EnvironmentException::class);
        Environment::fromGlobals();
    }

    #[Test]
    public function from_globals_throws_for_an_empty_value(): void
    {
        $_ENV['APP_ENV'] = '';

        $this->expectException(EnvironmentException::class);
        Environment::fromGlobals();
    }

    #[Test]
    public function from_globals_throws_for_non_string_values(): void
    {
        $_ENV['APP_ENV'] = ['not', 'a', 'string'];

        $this->expectException(EnvironmentException::class);
        Environment::fromGlobals();
    }

    protected function setUp(): void
    {
        $this->appEnvSnapshot = AppEnvSnapshot::take();
        AppEnvSnapshot::clear();
    }

    protected function tearDown(): void
    {
        $this->appEnvSnapshot->restore();
    }
}
