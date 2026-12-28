<?php

declare(strict_types=1);

namespace Vestige\Tests\Config;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Config\DotenvLoader;

#[CoversClass(DotenvLoader::class)]
final class DotenvLoaderTest extends TestCase
{
    private const string VARIABLE = 'VESTIGE_DOTENV_PROBE';

    private string $directory;

    #[Test]
    public function loads_variables_from_the_env_file(): void
    {
        file_put_contents($this->directory . '/.env', sprintf("%s=from-file\n", self::VARIABLE));

        new DotenvLoader()->load($this->directory);

        self::assertSame('from-file', $_ENV[self::VARIABLE] ?? null);
    }

    #[Test]
    public function keeps_a_variable_that_is_already_set(): void
    {
        file_put_contents($this->directory . '/.env', sprintf("%s=from-file\n", self::VARIABLE));
        $_ENV[self::VARIABLE] = 'from-environment';
        $_SERVER[self::VARIABLE] = 'from-environment';

        new DotenvLoader()->load($this->directory);

        self::assertSame('from-environment', $_ENV[self::VARIABLE]);
    }

    /**
     * Some server setups expose a real variable only through getenv(). A .env value written to $_ENV would then win,
     * because Environment::fromGlobals() reads $_ENV first.
     */
    #[Test]
    public function keeps_a_variable_that_is_set_only_in_the_process_environment(): void
    {
        file_put_contents($this->directory . '/.env', sprintf("%s=from-file\n", self::VARIABLE));
        putenv(sprintf('%s=from-environment', self::VARIABLE));

        new DotenvLoader()->load($this->directory);

        self::assertArrayNotHasKey(self::VARIABLE, $_ENV);
        self::assertArrayNotHasKey(self::VARIABLE, $_SERVER);
        self::assertSame('from-environment', getenv(self::VARIABLE));
    }

    #[Test]
    public function ignores_a_missing_env_file(): void
    {
        new DotenvLoader()->load($this->directory);

        self::assertArrayNotHasKey(self::VARIABLE, $_ENV);
    }

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/vestige-dotenv-' . bin2hex(random_bytes(4));
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        unset($_ENV[self::VARIABLE], $_SERVER[self::VARIABLE]);
        putenv(self::VARIABLE);

        if (is_file($this->directory . '/.env')) {
            unlink($this->directory . '/.env');
        }

        rmdir($this->directory);
    }
}
