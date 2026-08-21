<?php

declare(strict_types=1);

use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Actions\User\GetUserPaginatedListAction;
use App\Contracts\Services\Cache\UserCacheServiceContract;

it('Should return 3 users when filters are empty', function (): void {
    $users = [
        ['id' => 1, 'name' => 'Alice', 'age' => 25, 'gender' => 'female', 'nationality' => 'RU'],
        ['id' => 2, 'name' => 'Bob', 'age' => 30, 'gender' => 'male', 'nationality' => 'RU'],
        ['id' => 3, 'name' => 'Charlie', 'age' => 35, 'gender' => 'male', 'nationality' => 'US'],
    ];

    $paginator = new LengthAwarePaginator(
        items: collect($users),
        total: count($users),
        perPage: 10,
        currentPage: 1
    );

    $userCacheServiceMock = $this->mock(UserCacheServiceContract::class);
    $query = UserSearchQuery::from([]);

    $userCacheServiceMock->shouldReceive('getPaginatedList')
        ->once()
        ->with($query)
        ->andReturn($paginator);

    $action = $this->app->make(GetUserPaginatedListAction::class, [$userCacheServiceMock]);
    $result = $action->execute($query);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($result->total())->toBe(3)
        ->and($result->count())->toBe(3)
        ->and($result->first())->toEqual($users[0]);
});

it('Should return 1 user when filtering by existing name', function (): void {
    $user = ['id' => 1, 'name' => 'Ivan', 'age' => 25, 'gender' => 'male', 'nationality' => 'RU'];

    $paginator = new LengthAwarePaginator(
        items: collect([$user]),
        total: 1,
        perPage: 10,
        currentPage: 1
    );

    $userCacheServiceMock = $this->mock(UserCacheServiceContract::class);
    $query = UserSearchQuery::from(['name' => 'Ivan']);

    $userCacheServiceMock->shouldReceive('getPaginatedList')
        ->once()
        ->with($query)
        ->andReturn($paginator);

    $action = $this->app->make(GetUserPaginatedListAction::class, [$userCacheServiceMock]);
    $result = $action->execute($query);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($result->total())->toBe(1)
        ->and($result->count())->toBe(1)
        ->and($result->first())->toEqual($user);
});

it('Should return 1 user when filtering by multiple filters', function (): void {
    $user = ['id' => 1, 'name' => 'Ivan', 'age' => 30, 'gender' => 'male', 'nationality' => 'RU'];

    $paginator = new LengthAwarePaginator(
        items: collect([$user]),
        total: 1,
        perPage: 10,
        currentPage: 1
    );

    $userCacheServiceMock = $this->mock(UserCacheServiceContract::class);
    $query = UserSearchQuery::from([
        'age' => 30,
        'gender' => 'male',
        'nationality' => 'RU',
    ]);

    $userCacheServiceMock->shouldReceive('getPaginatedList')
        ->once()
        ->with($query)
        ->andReturn($paginator);

    $action = $this->app->make(GetUserPaginatedListAction::class, [$userCacheServiceMock]);
    $result = $action->execute($query);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($result->total())->toBe(1)
        ->and($result->count())->toBe(1)
        ->and($result->first())->toEqual($user);
});

it('Should return empty result when no matching users', function (): void {
    $paginator = new LengthAwarePaginator(
        items: collect([]),
        total: 0,
        perPage: 10,
        currentPage: 1
    );

    $userCacheServiceMock = $this->mock(UserCacheServiceContract::class);
    $query = UserSearchQuery::from(['nationality' => 'UK']);

    $userCacheServiceMock->shouldReceive('getPaginatedList')
        ->once()
        ->with($query)
        ->andReturn($paginator);

    $action = $this->app->make(GetUserPaginatedListAction::class, [$userCacheServiceMock]);
    $result = $action->execute($query);

    expect($result)->toBeInstanceOf(LengthAwarePaginator::class)
        ->and($result->total())->toBe(0)
        ->and($result->count())->toBe(0)
        ->and($result->items())->toBeEmpty();
});
