<?php

declare(strict_types=1);

namespace Vestige\Http\Error;

use ErrorException;

final readonly class PhpErrorHandler
{
    private const int THROWN_LEVELS = E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED;

    /**
     * From this call on, PHP warnings, notices and user errors throw an ErrorException. Deprecations and errors
     * silenced by @ or error_reporting stay with PHP.
     */
    public function install(): void
    {
        set_error_handler($this->throwReportedError(...), self::THROWN_LEVELS);
    }

    /**
     * @return false when the error is silenced, so PHP's own handler takes it
     *
     * @throws ErrorException when the error is reported
     */
    private function throwReportedError(int $level, string $message, string $file, int $line): false
    {
        $isReported = (error_reporting() & $level) !== 0;
        if ($isReported === false) {
            return false;
        }

        throw new ErrorException(message: $message, code: 0, severity: $level, filename: $file, line: $line);
    }
}
