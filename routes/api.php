<?php

declare(strict_types=1);

use App\Http\Controllers\Api\UserController;

Route::apiResource(name: 'users', controller: UserController::class)->except(methods: ['show']);
