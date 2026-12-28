<?php

declare(strict_types=1);

namespace Vestige\Http;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response as NyholmResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Vestige\Http\Content\ContentInterface;
use Vestige\Http\Exceptions\ReservedHeaderException;

abstract readonly class Response implements ResponseInterface
{
    private const string CONTENT_TYPE_HEADER = 'Content-Type';

    private ResponseInterface $response;

    /**
     * @param array<string, string|list<string>> $headers
     * @throws ReservedHeaderException when $headers contains Content-Type
     */
    protected function __construct(HttpStatus $status, ?ContentInterface $content, array $headers)
    {
        if (self::containsHeader($headers, self::CONTENT_TYPE_HEADER)) {
            throw ReservedHeaderException::contentType();
        }

        $body = '';
        if ($content !== null) {
            $streamFactory = new Psr17Factory();
            $headers[self::CONTENT_TYPE_HEADER] = $content->contentType();
            $body = $content->stream($streamFactory);
        }

        $this->response = new NyholmResponse(
            status: $status->value,
            headers: $headers,
            body: $body,
            reason: $status->reasonPhrase(),
        );
    }

    /**
     * Header names are case-insensitive.
     *
     * @param array<string, string|list<string>> $headers
     */
    protected static function containsHeader(array $headers, string $name): bool
    {
        foreach (array_keys($headers) as $headerName) {
            if (strcasecmp($headerName, $name) === 0) {
                return true;
            }
        }

        return false;
    }

    public function getProtocolVersion(): string
    {
        return $this->response->getProtocolVersion();
    }

    public function withProtocolVersion(string $version): static
    {
        return clone($this, ['response' => $this->response->withProtocolVersion($version)]);
    }

    public function getHeaders(): array
    {
        return $this->response->getHeaders();
    }

    public function hasHeader(string $name): bool
    {
        return $this->response->hasHeader($name);
    }

    public function getHeader(string $name): array
    {
        return $this->response->getHeader($name);
    }

    public function getHeaderLine(string $name): string
    {
        return $this->response->getHeaderLine($name);
    }

    public function withHeader(string $name, $value): static
    {
        return clone($this, ['response' => $this->response->withHeader($name, $value)]);
    }

    public function withAddedHeader(string $name, $value): static
    {
        return clone($this, ['response' => $this->response->withAddedHeader($name, $value)]);
    }

    public function withoutHeader(string $name): static
    {
        return clone($this, ['response' => $this->response->withoutHeader($name)]);
    }

    public function getBody(): StreamInterface
    {
        return $this->response->getBody();
    }

    public function withBody(StreamInterface $body): static
    {
        return clone($this, ['response' => $this->response->withBody($body)]);
    }

    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function withStatus(int $code, string $reasonPhrase = ''): static
    {
        return clone($this, ['response' => $this->response->withStatus($code, $reasonPhrase)]);
    }

    public function getReasonPhrase(): string
    {
        return $this->response->getReasonPhrase();
    }
}
