<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\Gender;
use App\Contracts\UserRepository;
use App\DTO\Query\UserSearchQuery;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\UserCacheService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Contracts\Services\Cache\UserCacheServiceContract;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->cacheService = $this->app->make(abstract: UserCacheServiceContract::class);

    // Ключ кеша пагинированного списка не зависит от фильтров
    // (users:page-1:per-page-5), поэтому чистим кеш перед каждым тестом,
    // чтобы результаты одного теста не "протекали" в другой.
    Cache::tags([UserCacheService::TAG])->flush();
});

it('Gets paginated list from cache with empty filters', function (): void {
    User::factory()->count(4)->create();

    $query = UserSearchQuery::from([]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($list->total())->toBe(4)
        ->and($list->count())->toBe(4);
});

it('Returns paginated list from cache on subsequent calls', function (): void {
    $users = User::factory()->count(3)->create();

    $query = UserSearchQuery::from([]);

    $firstResult = $this->cacheService->getPaginatedList($query);

    expect($firstResult->total())->toBe(3);

    $cacheKey = $this->cacheService->getPaginatedListKey($query->page, UserRepository::DEFAULT_LIST_PAGINATION_PER_PAGE);

    expect(Cache::tags([UserCacheService::TAG])->has($cacheKey))->toBeTrue();

    // Bulk delete не триггерит model events, поэтому observer не сбросит кеш.
    // Если второй запрос всё ещё вернёт данные - значит, они пришли из кеша.
    User::query()->delete();

    $secondResult = $this->cacheService->getPaginatedList($query);

    expect($secondResult->total())->toBe(3)
        ->and($secondResult->items())->toEqual($firstResult->items());
});

it('Filters paginated list from cache by name', function (): void {
    $users = User::factory()->count(5)->create();

    $searchedUser = $users->first();

    $query = UserSearchQuery::from(['name' => $searchedUser->name]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list->total())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUser->toArray());
});

it('Filters paginated list from cache by age', function (): void {
    $searchedUserByAge = User::factory()->create();
    User::factory()->count(5)->create();

    $query = UserSearchQuery::from(['age' => $searchedUserByAge->age]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list->total())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUserByAge->toArray());
});

it('Filters paginated list from cache by gender', function (): void {
    $maleUser = User::factory()->create(['gender' => Gender::Male]);
    User::factory()->count(3)->create(['gender' => Gender::Female]);

    $query = UserSearchQuery::from(['gender' => Gender::Male]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list->total())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($maleUser->toArray());
});

it('Filters paginated list from cache by nationality', function (string $searchedNationality): void {
    $usersCount = 3;

    User::factory()->count($usersCount)->create(['nationality' => 'UK']);
    $usersWithSearchingNationality = User::factory()->count($usersCount)->create(['nationality' => $searchedNationality]);

    $query = UserSearchQuery::from(['nationality' => $searchedNationality]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list->total())->toBe($usersCount)
        ->and($list->items())->toEqual($usersWithSearchingNationality->map->toArray()->values()->all());
})->with(['RU', 'US']);

it('Gets paginated list from cache with full filters', function (): void {
    $searchedUser = User::factory()->create();
    User::factory()->count(10)->create();

    $query = UserSearchQuery::from([
        'name' => $searchedUser->name.' '.$searchedUser->surname.' '.$searchedUser->patronymic,
        'age' => $searchedUser->age,
        'gender' => $searchedUser->gender,
        'nationality' => $searchedUser->nationality,
    ]);

    $list = $this->cacheService->getPaginatedList($query);

    expect($list->total())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUser->toArray());
});

it('Stores user to cache', function (): void {
    $user = User::factory()->create();

    $this->cacheService->updateOrCreate($user);

    $cacheKey = $this->cacheService->getUserKey($user->id);

    expect(Cache::tags([UserCacheService::TAG])->has($cacheKey))->toBeTrue();
});

it('Updates existing user in cache', function (): void {
    $user = User::factory()->create();

    $this->cacheService->updateOrCreate($user);

    $newName = 'labubu';

    expect($user->name)->not->toBe($newName);

    $user->name = $newName;

    $this->cacheService->updateOrCreate($user);

    $cacheKey = $this->cacheService->getUserKey($user->id);
    $userFromCache = Cache::tags([UserCacheService::TAG])->get($cacheKey);

    expect(data_get($userFromCache, key: 'name'))->toBe($newName);
});

it('Deletes data from cache', function (): void {
    $user = User::factory()->create();

    $this->cacheService->updateOrCreate($user);

    $this->cacheService->delete($user);

    $cacheKey = $this->cacheService->getUserKey($user->id);

    expect(Cache::tags([UserCacheService::TAG])->has($cacheKey))->toBeFalse();
});

it('Flush all data from cache', function (): void {
    $users = User::factory()->count(3)->create();

    $users->each(fn (User $user) => $this->cacheService->updateOrCreate($user));

    $this->cacheService->flushAll();

    expect(Cache::tags([UserCacheService::TAG])->get($this->cacheService->getUserKey($users->first()->id)))->toBeEmpty();
});
