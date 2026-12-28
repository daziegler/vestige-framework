<?php

declare(strict_types=1);

namespace Vestige\Filesystem;

use Closure;

/**
 * @internal
 *
 * @template-covariant TResult
 */
final readonly class FileOperation
{
    private const int CAPTURED_LEVELS = E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE;

    /**
     * @param TResult $result
     * @param string|null $warning the first warning or notice PHP raised during the call
     */
    private function __construct(
        public mixed $result,
        public ?string $warning,
    ) {}

    /**
     * Runs a call to PHP's file functions and keeps its warning, which reaches no other error handler.
     *
     * @template TCallResult
     *
     * @param Closure(): TCallResult $call
     *
     * @return self<TCallResult>
     */
    public static function attempt(Closure $call): self
    {
        /** @var list<string> $warnings */
        $warnings = [];
        set_error_handler(
            static function (int $level, string $message) use (&$warnings): true {
                $warnings[] = $message;

                return true;
            },
            self::CAPTURED_LEVELS,
        );

        try {
            $result = $call();
        } finally {
            restore_error_handler();
        }

        return new self(result: $result, warning: $warnings[0] ?? null);
    }
}
