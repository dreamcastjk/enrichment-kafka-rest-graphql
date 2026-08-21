<?php

declare(strict_types=1);

use App\Models\User;
use App\Contracts\Services\Cache\UserCacheServiceContract;

beforeEach(function (): void {
    $this->cacheService = $this->app->make(abstract: UserCacheServiceContract::class);
});

test('Gets user cache key', function (): void {
    $user = User::factory()->create();

    $key = $this->cacheService->getUserKey($user->id);

    expect($key)->toEqual("user:id-$user->id");
});

test('Gets paginated list cache key', function (): void {
    $key = $this->cacheService->getPaginatedListKey(page: 1, perPage: 1);

    expect($key)->toEqual('users:page-1:per-page-1');
});
