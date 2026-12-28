<?php

declare(strict_types=1);

namespace Vestige\Http;

use Nyholm\Psr7\Response as NyholmResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

final readonly class Response implements ResponseInterface
{
    private ResponseInterface $response;

    /**
     * @param array<string, string|list<string>> $headers
     */
    public function __construct(HttpStatus $status, array $headers = [], string $body = '')
    {
        $this->response = new NyholmResponse(
            status: $status->value,
            headers: $headers,
            body: $body,
            reason: $status->reasonPhrase(),
        );
    }

    public function getProtocolVersion(): string
    {
        return $this->response->getProtocolVersion();
    }

    public function withProtocolVersion(string $version): self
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

    public function withHeader(string $name, $value): self
    {
        return clone($this, ['response' => $this->response->withHeader($name, $value)]);
    }

    public function withAddedHeader(string $name, $value): self
    {
        return clone($this, ['response' => $this->response->withAddedHeader($name, $value)]);
    }

    public function withoutHeader(string $name): self
    {
        return clone($this, ['response' => $this->response->withoutHeader($name)]);
    }

    public function getBody(): StreamInterface
    {
        return $this->response->getBody();
    }

    public function withBody(StreamInterface $body): self
    {
        return clone($this, ['response' => $this->response->withBody($body)]);
    }

    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function withStatus(int $code, string $reasonPhrase = ''): self
    {
        return clone($this, ['response' => $this->response->withStatus($code, $reasonPhrase)]);
    }

    public function getReasonPhrase(): string
    {
        return $this->response->getReasonPhrase();
    }
}
