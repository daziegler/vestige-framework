<?php

declare(strict_types=1);

use Vestige\Http\Routing\Route;
use Vestige\Http\Routing\RouteCollection;
use Vestige\Tests\Kernel\Fixtures\GreetingController;

return new RouteCollection([
    Route::get('/', GreetingController::class),
]);
