<?php

declare(strict_types=1);

namespace Vestige\Tests\Fixtures;

use Closure;
use Vestige\Http\Error\PhpErrorHandler;

/**
 * PHPUnit lowers error_reporting while a test runs, so the handler would ignore every warning. It also marks a test
 * that leaves a handler behind as risky.
 */
final readonly class WithPhpErrorHandler
{
    /**
     * @template TResult
     *
     * @param Closure(): TResult $action
     *
     * @return TResult
     */
    public static function run(Closure $action, int $errorReporting = E_ALL): mixed
    {
        $previousErrorReporting = error_reporting($errorReporting);
        new PhpErrorHandler()->install();

        try {
            return $action();
        } finally {
            restore_error_handler();
            error_reporting($previousErrorReporting);
        }
    }
}
