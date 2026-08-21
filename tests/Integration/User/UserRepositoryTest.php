<?php

declare(strict_types=1);

use App\Models\User;
use App\DTO\UserData;
use App\Enums\Gender;
use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Contracts\UserRepository as UserRepositoryContract;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->repository = $this->app->make(abstract: UserRepositoryContract::class);

    // Disable UserObserver for excluding redis caching
    $this->originalDispatcher = User::getEventDispatcher();
    User::unsetEventDispatcher();
});

afterEach(function (): void {
    if (! empty($this->originalDispatcher)) {
        User::setEventDispatcher($this->originalDispatcher);
    }
});

it('Ensure repository calls actually responsible class', function (): void {
    expect($this->repository->getModel())->toBe(User::class);
});

it('List of users is paginated list', function (): void {
    $query = UserSearchQuery::from([]);

    $list = $this->repository->getPaginatedList($query);

    expect(get_class($list))->toBe(LengthAwarePaginator::class);
});

it('List of users is actually user model', function (): void {
    User::factory(count: 4)->create();

    $query = UserSearchQuery::from([]);

    $list = $this->repository->getPaginatedList($query);

    $list->each(static function ($user): void {
        expect(get_class($user))->toBe(User::class);
    });
});

it('Getting provided users in list', function (): void {
    $users = User::factory(count: 10)->create();

    $query = UserSearchQuery::from([]);

    $list = $this->repository->getPaginatedList($query);

    $expectedUsersList = $users->take(5);

    expect($expectedUsersList->toArray())->toEqual(data_get($list->toArray(), 'data'));
});

it('Filters users by name', function (): void {
    $users = User::factory(count: 5)->create();

    $searchedUser = $users->first();

    $query = UserSearchQuery::from(['name' => $searchedUser->name]);

    $list = $this->repository->getPaginatedList($query);

    expect($list->count())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUser->toArray());
});

it('Filters users by age', function (): void {
    $searchedUserByAge = User::factory()->create();
    User::factory(count: 5)->create();

    $query = UserSearchQuery::from(['age' => $searchedUserByAge->age]);

    $list = $this->repository->getPaginatedList($query);

    expect($list->count())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUserByAge->toArray());
});

it('Filters users by gender', function (): void {
    $maleUser = User::factory()->create(['gender' => Gender::Male]);
    User::factory(count: 3)->create(['gender' => Gender::Female]);

    $query = UserSearchQuery::from(['gender' => Gender::Male]);

    $list = $this->repository->getPaginatedList($query);

    expect($list->count())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($maleUser->toArray());
});

it('Filters users by nationality', function (string $searchedNationality): void {
    $usersCount = 3;

    User::factory(count: $usersCount)->create(['nationality' => 'UK']);
    $usersWithSearchingNationality = User::factory(count: $usersCount)->create(['nationality' => $searchedNationality]);

    $query = UserSearchQuery::from(['nationality' => $searchedNationality]);

    $list = $this->repository->getPaginatedList($query);

    expect($list->count())->toBe($usersCount)
        ->and(data_get($list->toArray(), key: 'data'))->toEqual($usersWithSearchingNationality->toArray());
})->with(['RU', 'US']);

it('Getting user with full filters', function (): void {
    $searchedUser = User::factory()->create();
    User::factory()->count(10)->create();

    $query = UserSearchQuery::from([
        'name' => $searchedUser->name.' '.$searchedUser->surname.' '.$searchedUser->patronymic,
        'age' => $searchedUser->age,
        'gender' => $searchedUser->gender,
        'nationality' => $searchedUser->nationality,
    ]);

    $list = $this->repository->getPaginatedList($query);

    expect($list->count())->toBe(1)
        ->and(data_get($list->toArray(), key: 'data.0'))->toEqual($searchedUser->toArray());
});

it(
    description: 'Stores user by provided data',
    closure: function (
        string $name,
        string $surname,
        ?string $patronymic,
        int $age,
        Gender $gender,
        string $nationality
    ): void {
        $data = UserData::from([
            'name' => $name,
            'surname' => $surname,
            'patronymic' => $patronymic,
            'age' => $age,
            'gender' => $gender,
            'nationality' => $nationality,
        ]);

        $this->repository->store($data);

        $this->assertDatabaseHas(User::class, $data->toArray());
    })->with([
        [
            'name' => 'Iven',
            'surname' => 'Ivanov',
            'patronymic' => 'Ivanovich',
            'age' => 19,
            'gender' => Gender::Male,
            'nationality' => 'RU',
        ],
        [
            'name' => 'John',
            'surname' => 'Doe',
            'patronymic' => null,
            'age' => 19,
            'gender' => Gender::Male,
            'nationality' => 'RU',
        ],
    ]);

it('Updates existing user', function (): void {
    $user = User::factory()->create();

    // $user->update() мутирует модель в памяти, поэтому фиксируем
    // исходные атрибуты ДО вызова репозитория.
    $originalUserData = $user->except(attributes: ['id', 'created_at', 'updated_at']);

    $data = UserData::from([
        'name' => 'Iven',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 19,
        'gender' => Gender::Male,
        'nationality' => 'RU',
    ]);

    $this->repository->update($user, $data);

    $this->assertDatabaseHas(User::class, $data->toArray());
    $this->assertDatabaseMissing(User::class, $originalUserData);
});

it('Delete provided user', function (): void {
    $users = User::factory()->count(count: 10)->create();
    $userToDelete = $users->first();

    $excludedUserAttributes = ['id', 'created_at', 'updated_at'];

    $this->assertDatabaseCount(User::class, $users->count());
    $this->assertDatabaseHas(User::class, $userToDelete->except(attributes: $excludedUserAttributes));

    $this->repository->delete($userToDelete);

    $this->assertDatabaseCount(User::class, count: $users->count() - 1);
    $this->assertDatabaseMissing(User::class, $userToDelete->except(attributes: $excludedUserAttributes));
});
