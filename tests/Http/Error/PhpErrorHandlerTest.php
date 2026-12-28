<?php

declare(strict_types=1);

namespace Vestige\Tests\Http\Error;

use ErrorException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\Error\PhpErrorHandler;
use Vestige\Tests\Fixtures\WithPhpErrorHandler;

#[CoversClass(PhpErrorHandler::class)]
final class PhpErrorHandlerTest extends TestCase
{
    #[Test]
    public function throws_a_php_warning_with_its_level_and_origin(): void
    {
        $missingFile = __DIR__ . '/missing.txt';

        try {
            WithPhpErrorHandler::run(static fn(): string|false => file_get_contents($missingFile));
            self::fail('The warning was not thrown.');
        } catch (ErrorException $errorException) {
            self::assertSame(E_WARNING, $errorException->getSeverity());
            self::assertStringContainsString($missingFile, $errorException->getMessage());
            self::assertSame(__FILE__, $errorException->getFile());
        }
    }

    #[Test]
    #[DataProvider('thrownLevels')]
    public function throws_triggered_errors(int $level): void
    {
        $this->expectException(ErrorException::class);
        $this->expectExceptionMessage('triggered');

        WithPhpErrorHandler::run(static fn(): bool => trigger_error('triggered', $level));
    }

    /** @return iterable<string, array{int}> */
    public static function thrownLevels(): iterable
    {
        yield 'warning' => [E_USER_WARNING];
        yield 'notice' => [E_USER_NOTICE];
    }

    #[Test]
    public function carries_on_after_an_error_suppressed_with_the_at_operator(): void
    {
        $contents = WithPhpErrorHandler::run(
            static fn(): string|false => @file_get_contents(__DIR__ . '/missing.txt'),
        );

        self::assertFalse($contents);
    }

    #[Test]
    public function carries_on_after_an_error_that_error_reporting_turns_off(): void
    {
        $contents = WithPhpErrorHandler::run(
            action: static fn(): string|false => file_get_contents(__DIR__ . '/missing.txt'),
            errorReporting: E_ALL & ~E_WARNING,
        );

        self::assertFalse($contents);
    }

    /**
     * PHP reports the deprecation itself, so its output is turned off for this test.
     */
    #[Test]
    public function leaves_deprecations_to_php(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '0');

        WithPhpErrorHandler::run(static fn(): bool => trigger_error('old api', E_USER_DEPRECATED));

        self::assertSame('old api', error_get_last()['message'] ?? null);
    }

    protected function tearDown(): void
    {
        ini_restore('display_errors');
        ini_restore('log_errors');
        error_clear_last();
    }
}
