<?php

declare(strict_types=1);

namespace Vestige\Tests\Http;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Vestige\Http\ServerRequestReader;

#[CoversClass(ServerRequestReader::class)]
final class ServerRequestReaderTest extends TestCase
{
    /** @var array<mixed> */
    private array $serverSnapshot;

    /** @var array<mixed> */
    private array $querySnapshot;

    #[Test]
    public function reads_method_path_and_query_from_the_globals(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/users?page=2';
        $_SERVER['HTTP_HOST'] = 'example.test';
        $_GET = ['page' => '2'];

        $request = new ServerRequestReader()->fromGlobals();

        self::assertSame('POST', $request->getMethod());
        self::assertSame('/users', $request->getUri()->getPath());
        self::assertSame(['page' => '2'], $request->getQueryParams());
    }

    protected function setUp(): void
    {
        $this->serverSnapshot = $_SERVER;
        $this->querySnapshot = $_GET;
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->serverSnapshot;
        $_GET = $this->querySnapshot;
    }
}
