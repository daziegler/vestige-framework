<?php

declare(strict_types=1);

use Vestige\Http\Routing\Route;
use Vestige\Http\Routing\RouteCollection;
use Vestige\Tests\Http\Fixtures\HelloController;

return new RouteCollection([
    Route::get('/', HelloController::class),
]);
