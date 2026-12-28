<?php

declare(strict_types=1);

use Vestige\Http\Routing\Route;
use Vestige\Http\Routing\RouteCollection;
use Vestige\Tests\Kernel\Fixtures\AutowiredSharingController;
use Vestige\Tests\Kernel\Fixtures\ClosureSharingController;

return new RouteCollection([
    Route::get('/autowired', AutowiredSharingController::class),
    Route::get('/closure', ClosureSharingController::class),
]);
