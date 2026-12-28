<?php

declare(strict_types=1);

namespace Vestige\Tests\Session\Storage;

use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Vestige\Session\Exceptions\SessionStorageException;
use Vestige\Session\Storage\FileSessionStorage;
use Vestige\Session\Storage\SessionStorageInterface;
use Vestige\Tests\Clock\Fixtures\FrozenClock;
use Vestige\Tests\Fixtures\UnopenableFiles;
use Vestige\Tests\Fixtures\VanishingFiles;
use Vestige\Tests\Fixtures\WithPhpErrorHandler;

#[CoversClass(FileSessionStorage::class)]
final class FileSessionStorageTest extends SessionStorageContractTestCase
{
    private const string ID = 'cccccccccccccccccccccccccccccccc';

    private string $dir;

    protected function createStorage(FrozenClock $clock): SessionStorageInterface
    {
        $this->dir = sys_get_temp_dir() . '/vestige_test_' . bin2hex(random_bytes(8));

        return new FileSessionStorage($this->dir, $clock);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->dir) === false) {
            return;
        }

        foreach (glob($this->dir . '/*') ?: [] as $path) {
            if (is_dir($path)) {
                rmdir($path);

                continue;
            }

            unlink($path);
        }

        rmdir($this->dir);
    }

    private function sessionFile(): string
    {
        return $this->dir . '/' . hash('sha256', self::ID);
    }

    public static function setUpBeforeClass(): void
    {
        UnopenableFiles::register();
        VanishingFiles::register();
    }

    public static function tearDownAfterClass(): void
    {
        UnopenableFiles::unregister();
        VanishingFiles::unregister();
    }

    #[Test]
    public function corrupt_json_reads_as_null(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        file_put_contents($this->sessionFile(), '{not json');

        self::assertNull($this->storage->read(self::ID));
    }

    #[Test]
    public function valid_json_that_is_not_an_array_reads_as_null(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        file_put_contents($this->sessionFile(), '"5"');

        self::assertNull($this->storage->read(self::ID));
    }

    #[Test]
    public function payload_without_envelope_reads_as_null(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        file_put_contents($this->sessionFile(), '{"user": 42}');

        self::assertNull($this->storage->read(self::ID));
    }

    #[Test]
    public function directory_is_created_private(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);

        self::assertSame('0700', substr(sprintf('%o', fileperms($this->dir)), -4));
    }

    #[Test]
    public function session_files_are_private(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);

        self::assertSame('0600', substr(sprintf('%o', fileperms($this->sessionFile())), -4));
    }

    #[Test]
    public function unwritable_directory_throws(): void
    {
        $storage = new FileSessionStorage('/proc/vestige-cannot-exist', $this->clock);

        $this->expectException(SessionStorageException::class);
        $this->expectExceptionMessage('mkdir()');
        $storage->write(self::ID, [], 100);
    }

    #[Test]
    public function unencodable_data_throws(): void
    {
        $this->expectException(SessionStorageException::class);
        $this->expectExceptionMessage('Malformed UTF-8 characters');
        $this->storage->write(self::ID, ['bad' => "\xB1\x31"], 100);
    }

    #[Test]
    #[DataProvider('malformedIdCalls')]
    public function malformed_ids_are_rejected_by_every_method(Closure $call): void
    {
        $this->expectException(SessionStorageException::class);

        $call($this->storage);
    }

    /** @return iterable<string, array{Closure(SessionStorageInterface): mixed}> */
    public static function malformedIdCalls(): iterable
    {
        yield 'read' => [static fn(SessionStorageInterface $storage): ?array => $storage->read('../escape')];
        yield 'write' => [static fn(SessionStorageInterface $storage) => $storage->write('../escape', [], 100)];
        yield 'touch' => [static fn(SessionStorageInterface $storage) => $storage->touch('../escape')];
        yield 'destroy' => [static fn(SessionStorageInterface $storage) => $storage->destroy('../escape')];
    }

    #[Test]
    public function gc_on_missing_directory_is_a_noop(): void
    {
        $storage = new FileSessionStorage($this->dir . '/missing', $this->clock);

        $storage->gc();

        self::assertDirectoryDoesNotExist($this->dir . '/missing');
    }

    #[Test]
    public function file_deleted_between_the_check_and_the_read_reads_as_null(): void
    {
        $storage = new FileSessionStorage(VanishingFiles::DIRECTORY, $this->clock);

        self::assertNull($storage->read(self::ID));
    }

    #[Test]
    public function read_of_a_file_that_cannot_be_opened_throws_with_the_reason(): void
    {
        $storage = new FileSessionStorage(UnopenableFiles::DIRECTORY, $this->clock);

        $this->expectException(SessionStorageException::class);
        $this->expectExceptionMessage('Failed to open stream');

        $storage->read(self::ID);
    }

    /**
     * PHP opens the file and then fails to read it, so file_get_contents() returns an empty string instead of false.
     */
    #[Test]
    public function read_that_fails_after_opening_the_file_throws_with_the_reason(): void
    {
        mkdir($this->dir);
        symlink('/proc/self/mem', $this->sessionFile());

        $this->expectException(SessionStorageException::class);
        $this->expectExceptionMessage('Input/output error');

        $this->storage->read(self::ID);
    }

    #[Test]
    public function touch_of_a_file_it_cannot_change_throws_with_the_reason(): void
    {
        $storage = new FileSessionStorage(UnopenableFiles::DIRECTORY, $this->clock);

        $this->expectException(SessionStorageException::class);
        $this->expectExceptionMessage('touch()');

        $storage->touch(self::ID);
    }

    #[Test]
    public function gc_keeps_a_file_it_cannot_read(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        chmod($this->sessionFile(), 0);

        $this->storage->gc();

        self::assertFileExists($this->sessionFile());
    }

    /**
     * Paths end up in logs, and whoever reads a live session ID there can take over the session.
     */
    #[Test]
    #[DataProvider('failingCalls')]
    public function failures_do_not_reveal_the_session_id(Closure $call): void
    {
        $storage = new FileSessionStorage(UnopenableFiles::DIRECTORY, $this->clock);

        try {
            $call($storage);
            self::fail('The call did not fail.');
        } catch (SessionStorageException $sessionStorageException) {
            self::assertStringNotContainsString(self::ID, $sessionStorageException->getMessage());
        }
    }

    /** @return iterable<string, array{Closure(SessionStorageInterface): mixed}> */
    public static function failingCalls(): iterable
    {
        yield 'read' => [static fn(SessionStorageInterface $storage): ?array => $storage->read(self::ID)];
        yield 'write' => [static fn(SessionStorageInterface $storage) => $storage->write(self::ID, [], 100)];
        yield 'touch' => [static fn(SessionStorageInterface $storage) => $storage->touch(self::ID)];
    }

    #[Test]
    public function gc_removes_an_expired_file_named_after_the_session_id_by_an_older_version(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        $oldFile = $this->dir . '/' . self::ID;
        rename($this->sessionFile(), $oldFile);
        $this->clock->advance(101);

        $this->storage->gc();

        self::assertFileDoesNotExist($oldFile);
    }

    #[Test]
    public function gc_leaves_a_subdirectory_alone(): void
    {
        mkdir($this->dir . '/subdirectory', 0700, true);

        $this->storage->gc();

        self::assertDirectoryExists($this->dir . '/subdirectory');
    }

    #[Test]
    public function gc_removes_a_corrupt_file(): void
    {
        $this->storage->write(self::ID, ['user' => 42], 100);
        file_put_contents($this->sessionFile(), '{not json');

        $this->storage->gc();

        self::assertFileDoesNotExist($this->sessionFile());
    }

    #[Test]
    public function directory_that_refuses_new_files_throws_a_storage_exception_while_php_errors_throw(): void
    {
        $storage = new FileSessionStorage(UnopenableFiles::DIRECTORY, $this->clock);

        $this->expectException(SessionStorageException::class);

        WithPhpErrorHandler::run(static fn() => $storage->write(self::ID, ['user' => 42], 100));
    }

    #[Test]
    public function failed_rename_throws_a_storage_exception_and_leaves_no_temp_file_while_php_errors_throw(): void
    {
        mkdir($this->sessionFile(), 0700, true);

        try {
            WithPhpErrorHandler::run(fn() => $this->storage->write(self::ID, ['user' => 42], 100));
            self::fail('The failed rename was not reported.');
        } catch (SessionStorageException $sessionStorageException) {
            self::assertStringContainsString('Is a directory', $sessionStorageException->getMessage());
            self::assertSame([$this->sessionFile()], glob($this->dir . '/*'));
        }
    }
}
