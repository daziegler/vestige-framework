<?php

declare(strict_types=1);

use App\Http\HelloController;
use Vestige\Http\Routing\Route;
use Vestige\Http\Routing\RouteCollection;

return new RouteCollection([
    Route::get('/', HelloController::class),
]);
