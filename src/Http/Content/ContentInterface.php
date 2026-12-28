<?php

declare(strict_types=1);

namespace Vestige\Http\Content;

interface ContentInterface
{
    public function contentType(): string;

    public function body(): string;
}
