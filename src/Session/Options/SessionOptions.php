<?php

declare(strict_types=1);

namespace Vestige\Session\Options;

final readonly class SessionOptions
{
    public function __construct(
        public SessionCookie $cookie,
        public SessionLifetime $lifetime,
        public string $storageDir,
        public GarbageCollection $garbageCollection,
    ) {}
}
