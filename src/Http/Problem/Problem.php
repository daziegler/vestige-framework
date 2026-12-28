<?php

declare(strict_types=1);

namespace Vestige\Http\Problem;

use Psr\Http\Message\ServerRequestInterface;
use Vestige\Http\Exceptions\HttpStatusExceptionInterface;
use Vestige\Http\Exceptions\PublicMessageInterface;
use Vestige\Http\Exceptions\UnexpectedStatusException;
use Vestige\Http\HttpStatus;

final readonly class Problem
{
    /**
     * @param array<string, mixed> $extensions
     * @throws UnexpectedStatusException when $status is not 4xx or 5xx
     */
    public function __construct(
        private HttpStatus $status,
        private string $title,
        private string $type = Rfc9457::DEFAULT_TYPE,
        private ?string $detail = null,
        private ?string $instance = null,
        private array $extensions = [],
    ) {
        if ($status->isError() === false) {
            throw UnexpectedStatusException::notAnError($status);
        }
    }

    /**
     * @throws UnexpectedStatusException when $status is not 4xx or 5xx
     */
    public static function forStatus(HttpStatus $status): self
    {
        return new self(status: $status, title: $status->reasonPhrase());
    }

    /**
     * @throws UnexpectedStatusException when $status is not 4xx or 5xx
     */
    public static function forRequest(HttpStatus $status, ServerRequestInterface $request): self
    {
        $problem = self::forStatus($status);
        $path = $request->getUri()->getPath();
        if ($path === '') {
            return $problem;
        }

        return clone($problem, ['instance' => $path]);
    }

    /**
     * @throws UnexpectedStatusException when the exception's status is not 4xx or 5xx
     */
    public static function fromHttpException(
        HttpStatusExceptionInterface $exception,
        ServerRequestInterface $request,
    ): self {
        $problem = self::forRequest($exception->getStatusCode(), $request);
        if ($exception instanceof PublicMessageInterface) {
            return clone($problem, ['detail' => $exception->getPublicMessage()]);
        }

        return $problem;
    }

    public function withExtension(string $key, mixed $value): self
    {
        return clone($this, [
            'extensions' => [...$this->extensions, $key => $value],
        ]);
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): HttpStatus
    {
        return $this->status;
    }

    public function getDetail(): ?string
    {
        return $this->detail;
    }

    public function getInstance(): ?string
    {
        return $this->instance;
    }

    /** @return array<string, mixed> */
    public function getExtensions(): array
    {
        return $this->extensions;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $base = [
            'type' => $this->type,
            'title' => $this->title,
            'status' => $this->status->value,
        ];

        if ($this->detail !== null) {
            $base['detail'] = $this->detail;
        }

        if ($this->instance !== null) {
            $base['instance'] = $this->instance;
        }

        return [...$base, ...$this->extensions];
    }
}
