# Vestige

A tiny SOLID PHP framework. Built for PHP 8.5+.

## Status

Stable. Follows [Semantic Versioning](https://semver.org/).

## Installation

```bash
composer require vestige/kernel
```

Until the package is published on Packagist, add the repository to your `composer.json`:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/daziegler/vestige-framework" }
    ],
    "require": {
        "vestige/kernel": "^2.1"
    }
}
```

## Usage

A minimal app needs a front controller, a routes file, and an app config.

`public/index.php`:

```php
<?php

declare(strict_types=1);

use Vestige\Http\Error\PhpErrorHandler;
use Vestige\Http\ResponseEmitter;
use Vestige\Http\ServerRequestReader;
use Vestige\Kernel;

require __DIR__ . '/../vendor/autoload.php';

new PhpErrorHandler()->install();

$request = new ServerRequestReader()->fromGlobals();

$kernel = new Kernel(basePath: dirname(__DIR__));
$kernel->boot();
$response = $kernel->handle($request);

new ResponseEmitter()->emit($response);
```

`PhpErrorHandler` makes PHP warnings and notices throw, so `ErrorHandlerMiddleware` turns them into a logged 500. Without it the request carries on with a null or false value and can save wrong data. Deprecations, and errors silenced with `@` or `error_reporting`, stay with PHP. A warning during `boot()` or while the response is sent ends in PHP's own fatal error, because the middleware doesn't cover those steps.

Install it in the front controller, not in code that tests run: PHPUnit marks a test that leaves an error handler behind as risky and stops reporting its warnings and deprecations.

`routes.php`:

```php
<?php

declare(strict_types=1);

use App\Http\HelloController;
use Vestige\Http\Routing\Route;
use Vestige\Http\Routing\RouteCollection;

return new RouteCollection([
    Route::get('/', HelloController::class),
]);
```

A controller:

```php
<?php

declare(strict_types=1);

namespace App\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Vestige\Http\ControllerInterface;
use Vestige\Http\Response\HtmlResponse;

final class HelloController implements ControllerInterface
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        return new HtmlResponse('<h1>Hello, Vestige!</h1>');
    }
}
```

`config/app.php`:

```php
<?php

declare(strict_types=1);

use Psr\Log\LoggerInterface;
use Vestige\Environment;
use Vestige\Http\Error\DevErrorProvider;
use Vestige\Http\Error\ErrorHandlerMiddleware;
use Vestige\Http\Error\ProdErrorProvider;
use Vestige\Log\LoggingProvider;

return [
    'providers' => [
        LoggingProvider::class,
        match (Environment::fromGlobals()) {
            Environment::Development => DevErrorProvider::class,
            default => ProdErrorProvider::class,
        },
    ],
    'eager' => [
        LoggerInterface::class,
    ],
    'middleware' => [
        ErrorHandlerMiddleware::class,
    ],
];
```

`APP_ENV` must be `development`, `production` or `testing`, set in the environment or in `.env`; a real environment variable wins. `boot()` loads `.env` before config files run and before the container binds `Environment`, so config files that read it through `Environment::fromGlobals()` see the same value. An unset, empty or unknown `APP_ENV` throws `EnvironmentException` at boot.

Middleware runs in list order, first entry outermost. Keep `ErrorHandlerMiddleware` first so it catches failures from every later middleware. With `SessionMiddleware` after it, session writes from a request that throws are discarded.

An app that registers `SessionProvider` needs `config/session.php` with a `SessionOptions` under `options`. Every option is required except the cookie's `domain`. `SessionCookie`, `SessionLifetime` and `GarbageCollection` reject invalid values when the config loads, and `SessionProvider` throws at boot when `options` is missing or not a `SessionOptions`.

```php
<?php

declare(strict_types=1);

use Vestige\Environment;
use Vestige\Http\SameSite;
use Vestige\Session\Options\GarbageCollection;
use Vestige\Session\Options\SessionCookie;
use Vestige\Session\Options\SessionLifetime;
use Vestige\Session\Options\SessionOptions;

return [
    'options' => new SessionOptions(
        cookie: new SessionCookie(
            name: 'vestige_session',
            path: '/',
            secure: Environment::fromGlobals() !== Environment::Development,
            httpOnly: true,
            sameSite: SameSite::Lax,
        ),
        lifetime: SessionLifetime::hours(2),
        storageDir: sys_get_temp_dir() . '/vestige_sessions',
        garbageCollection: GarbageCollection::oneIn(100),
    ),
];
```

A session file that exists but can't be read or extended, for example because its owner changed, throws `SessionStorageException`. The visitor gets a logged 500 instead of being logged out silently, and garbage collection leaves the file alone.

Session files are named after the SHA-256 hash of the session ID, so a path in a log doesn't reveal the ID.

## Features

- `Vestige\Kernel` — explicit `boot()` that loads `.env`, PSR-15 `RequestHandlerInterface`, no static state, no facades. `providers:` takes provider instances, registered after the configured providers and before eager loading.
- `Vestige\Environment` — `APP_ENV` as an enum (`Development`, `Production`, `Testing`), bound in the container after `.env` loads.
- `Vestige\Config\Config` — PHP arrays from `config/`, dot-notation access, `get()` strict vs `getOr()` fallback.
- `Vestige\Container\Container` — wraps `league/container` with reflection auto-wiring by type, generic typed `get()`. Every service is shared: one instance per kernel, so one per request only when each request boots its own kernel. `bind($id, Foo::class)` resolves `Foo` through the container; `register(Foo::class)` autowires it and throws when `Foo` can't be instantiated, such as an interface or an abstract class. `bind()` and `register()` throw on an id that is already bound; `replace()` overrides an existing binding and throws on an unbound one, including an autowired class nobody bound.
- `Vestige\Container\ServiceProviderInterface` — Vestige-native: `register(ContainerInterface): void`.
- `Vestige\Http\Routing\Route` / `RouteCollection` — immutable VOs, validation via `Route::create()`, varargs `withMiddleware()`.
- `Vestige\Http\Routing\Router` — FastRoute adapter via `Vestige\Http\Routing\DispatcherInterface`, typed dispatch results, decoded path vars.
- `Vestige\Http\MiddlewarePipeline` — PSR-15, lazy container resolution.
- `Vestige\Http\Exceptions\*` — typed HTTP exceptions, each behind `HttpExceptionInterface`; the ones that carry a status implement `HttpStatusExceptionInterface`.
- `Vestige\Http\HttpStatus` — every code in the IANA registry with its reason phrase; `isError()` for 4xx and 5xx. `HttpException` and `Problem` only accept error statuses.
- `Vestige\Http\HttpMethod` — HTTP method enum.
- `Vestige\Http\ServerRequestReader` — builds the incoming PSR-7 request from PHP's globals.
- `Vestige\Http\Response` — abstract PSR-7 response built from an `HttpStatus`, content and headers. `Vestige\Http\Response\JsonResponse`, `HtmlResponse`, `FileResponse` (streamed from disk with its `Content-Length`, as download or inline), `RedirectResponse` and `EmptyResponse` extend it. For another format, implement `Vestige\Http\Content\ContentInterface` (a content type plus a PSR-7 body stream) and extend `Response` the same way. `Content-Type` comes only from the content.
- `Vestige\Http\ResponseEmitter` — PSR-7 response emission, chunked body output, throws if headers already sent.
- `Vestige\Http\Problem\Problem` — RFC 9457 problem details, built from HTTP exceptions or status codes.
- `Vestige\Http\Error\*` — error rendering pipeline: `ErrorHandlerMiddleware`, production + debug renderers, HTML + JSON problem formats.
- `Vestige\Http\Error\PhpErrorHandler` — turns PHP warnings and notices into `ErrorException`, installed by the front controller.
- `Vestige\Log\LoggingProvider` — PSR-3 `LoggerInterface` via Monolog, stderr stream handler.
- `Vestige\Clock\SystemClock` — PSR-20 `ClockInterface`, current time in PHP's default timezone. `SessionProvider` binds it unless something already provides `ClockInterface`.
- `Vestige\Session\*` — `SessionProvider` + `SessionMiddleware`, cookie-based IDs, file or in-memory storage behind `SessionStorageInterface`.

## Development

This repo is the `vestige/kernel` package; a dev-only demo app rides along (excluded from dist via `.gitattributes`).

```
.
├── src/                     # the framework itself
├── tests/                   # kernel tests
├── public/index.php         # demo app: front controller
├── routes.php               # demo app: returns a RouteCollection
├── config/                  # demo app: config (PHP files returning arrays)
└── app/                     # demo app: controllers
```

Requires Docker and [`just`](https://github.com/casey/just).

```bash
just build      # build the dev container
just composer install
just up         # serve on http://localhost:8000
just shell      # bash inside the dev container
just test       # PHPUnit
just coverage   # PHPUnit with the 99 % line-coverage gate
just stan       # PHPStan
just cs         # php-cs-fixer (dry-run)
just cs-fix     # php-cs-fixer (apply)
just rector     # Rector (dry-run)
just rector-fix # Rector (apply)
```

## License

MIT
