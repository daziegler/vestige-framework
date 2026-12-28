<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

use JsonException;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Vestige\Http\Content\Exceptions\JsonEncodingException;

final readonly class JsonContent implements ContentInterface
{
    private const string CONTENT_TYPE = 'application/json';

    private string $json;

    /**
     * @throws JsonEncodingException when $data cannot be encoded as JSON
     */
    public function __construct(mixed $data)
    {
        try {
            $this->json = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $jsonException) {
            throw JsonEncodingException::from($jsonException);
        }
    }

    public function contentType(): string
    {
        return self::CONTENT_TYPE;
    }

    public function stream(StreamFactoryInterface $streamFactory): StreamInterface
    {
        return $streamFactory->createStream($this->json);
    }
}
