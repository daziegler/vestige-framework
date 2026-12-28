<?php

declare(strict_types=1);

namespace Vestige\Tests\Filesystem;

use ErrorException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Vestige\Filesystem\FileOperation;
use Vestige\Tests\Fixtures\WithPhpErrorHandler;

#[CoversClass(FileOperation::class)]
final class FileOperationTest extends TestCase
{
    #[Test]
    public function keeps_the_result_of_a_call_without_a_warning(): void
    {
        $operation = FileOperation::attempt(static fn(): bool => is_file(__FILE__));

        self::assertTrue($operation->result);
        self::assertNull($operation->warning);
    }

    #[Test]
    public function keeps_the_warning_of_a_failed_call(): void
    {
        $missingFile = __DIR__ . '/missing.txt';

        $operation = FileOperation::attempt(static fn(): string|false => file_get_contents($missingFile));

        self::assertFalse($operation->result);
        self::assertSame(
            sprintf('file_get_contents(%s): Failed to open stream: No such file or directory', $missingFile),
            $operation->warning,
        );
    }

    /**
     * PHP reports the cause first and what it led to second.
     */
    #[Test]
    public function keeps_the_first_of_several_warnings(): void
    {
        $operation = FileOperation::attempt(static function (): void {
            trigger_error('cause', E_USER_WARNING);
            trigger_error('consequence', E_USER_WARNING);
        });

        self::assertSame('cause', $operation->warning);
    }

    #[Test]
    public function keeps_the_warning_while_php_errors_throw(): void
    {
        $operation = WithPhpErrorHandler::run(
            static fn(): FileOperation => FileOperation::attempt(
                static fn(): string|false => file_get_contents(__DIR__ . '/missing.txt'),
            ),
        );

        self::assertNotNull($operation->warning);
    }

    #[Test]
    public function hands_errors_back_to_the_installed_handler_after_the_call(): void
    {
        $this->expectException(ErrorException::class);

        WithPhpErrorHandler::run(static function (): void {
            FileOperation::attempt(static fn(): bool => is_file(__FILE__));
            trigger_error('after the call', E_USER_WARNING);
        });
    }

    #[Test]
    public function hands_errors_back_to_the_installed_handler_when_the_call_throws(): void
    {
        $this->expectException(ErrorException::class);

        WithPhpErrorHandler::run(static function (): void {
            try {
                FileOperation::attempt(static fn(): never => throw new RuntimeException('from the call'));
            } catch (RuntimeException) {
                trigger_error('after the call', E_USER_WARNING);
            }
        });
    }
}
