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
