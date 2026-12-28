<?php

declare(strict_types=1);

namespace Vestige\Http\Response;

use Vestige\Http\Response\Exceptions\InvalidContentDispositionException;

final readonly class ContentDisposition
{
    private const string ATTACHMENT = 'attachment';
    private const string INLINE = 'inline';
    private const int FIRST_PRINTABLE_ASCII = 0x20;
    private const int LAST_PRINTABLE_ASCII = 0x7E;
    private const string FALLBACK_CHARACTER = '_';

    /**
     * @throws InvalidContentDispositionException when $fileName is empty
     */
    private function __construct(private string $type, private string $fileName)
    {
        if ($fileName === '') {
            throw InvalidContentDispositionException::emptyFileName();
        }
    }

    /**
     * @throws InvalidContentDispositionException when $fileName is empty
     */
    public static function attachment(string $fileName): self
    {
        return new self(self::ATTACHMENT, $fileName);
    }

    /**
     * @throws InvalidContentDispositionException when $fileName is empty
     */
    public static function inline(string $fileName): self
    {
        return new self(self::INLINE, $fileName);
    }

    /**
     * RFC 6266: a quoted ASCII fallback name for old clients, plus the exact name encoded per RFC 8187.
     */
    public function headerValue(): string
    {
        return sprintf(
            '%s; filename="%s"; filename*=UTF-8\'\'%s',
            $this->type,
            self::asciiFallback($this->fileName),
            rawurlencode($this->fileName),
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
