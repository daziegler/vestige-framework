<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

enum ContentDisposition: string
{
    case Attachment = 'attachment';
    case Inline = 'inline';

    private const int FIRST_PRINTABLE_ASCII = 0x20;
    private const int LAST_PRINTABLE_ASCII = 0x7E;
    private const string FALLBACK_CHARACTER = '_';

    /**
     * RFC 6266: a quoted ASCII fallback name for old clients, plus the exact name encoded per RFC 8187.
     */
    public function headerValue(string $fileName): string
    {
        return sprintf(
            '%s; filename="%s"; filename*=UTF-8\'\'%s',
            $this->value,
            self::asciiFallback($fileName),
            rawurlencode($fileName),
        );
    }

    private static function asciiFallback(string $fileName): string
    {
        $fallback = '';
        foreach (str_split($fileName) as $character) {
            if (self::isQuotableAscii($character)) {
                $fallback .= $character;

                continue;
            }

            $fallback .= self::FALLBACK_CHARACTER;
        }

        return $fallback;
    }

    private static function isQuotableAscii(string $character): bool
    {
        $code = ord($character);
        if ($code < self::FIRST_PRINTABLE_ASCII || $code > self::LAST_PRINTABLE_ASCII) {
            return false;
        }

        return $character !== '"' && $character !== '\\';
    }
}
