<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\Gender;
use App\Contracts\UserRepository;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\UserCacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Cache::tags([UserCacheService::TAG])->flush();
});

it(description: 'Getting success paginated list of users', closure: function () {
    $users = User::factory(count: 10)->create();

    $queryParameters = [
        'name' => $users->first()->name,
        'age' => $users->first()->age,
        'gender' => $users->first()->gender,
        'nationality' => $users->first()->nationality,
    ];

    $response = $this->get(uri: route(name: 'users.index', parameters: $queryParameters));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'surname', 'patronymic', 'age', 'gender', 'nationality'],
            ],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ])
        ->assertJsonPath(path: 'meta.total', expect: 1)
        ->assertJsonPath(path: 'data.0.id', expect: $users->first()->id);
});

it('returns paginated list of users with pagination meta', function (): void {
    User::factory()->count(10)->create();

    $response = $this->get(uri: route(name: 'users.index'));

    $response->assertOk()
        ->assertJsonPath(path: 'meta.total', expect: 10)
        ->assertJsonPath(path: 'meta.per_page', expect: UserRepository::DEFAULT_LIST_PAGINATION_PER_PAGE)
        ->assertJsonPath(path: 'meta.current_page', expect: 1)
        ->assertJsonCount(count: 5, key: 'data');
});

it('returns empty paginated list when no users exist', function (): void {
    $this->get(uri: route(name: 'users.index'))
        ->assertOk()
        ->assertJsonPath(path: 'meta.total', expect: 0)
        ->assertJsonCount(count: 0, key: 'data');
});

it('filters users by name through the API', function (): void {
    $targetUser = User::factory()->create([
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
    ]);
    User::factory()->count(4)->create([
        'name' => 'Other',
        'surname' => 'Person',
    ]);

    $response = $this->get(uri: route(name: 'users.index', parameters: ['name' => 'Ivan Ivanov Ivanovich']));

    $response->assertOk()
        ->assertJsonPath(path: 'meta.total', expect: 1)
        ->assertJsonPath(path: 'data.0.id', expect: $targetUser->id);
});

it('filters users by gender through the API', function (): void {
    User::factory()->count(3)->create(['gender' => Gender::Female]);
    $maleUser = User::factory()->create(['gender' => Gender::Male]);

    $response = $this->get(uri: route(name: 'users.index', parameters: ['gender' => Gender::Male->value]));

    $response->assertOk()
        ->assertJsonPath(path: 'meta.total', expect: 1)
        ->assertJsonPath(path: 'data.0.gender', expect: Gender::Male->value);
});

it('rejects invalid gender filter', function (): void {
    $this->get(uri: route(name: 'users.index', parameters: ['gender' => 'unknown']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['gender']);
});

it(description: 'Stores user by given data', closure: function () {
    Http::preventStrayRequests();

    $data = [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 10,
        'gender' => Gender::Male->value,
        'nationality' => 'RU',
    ];

    $this->fakeEnrichmentAPIs(name: data_get($data, key: 'name'));

    $response = $this->post(uri: route(name: 'users.store'), data: $data);

    $response->assertCreated()
        ->assertJsonStructure([
            'data' => ['id', 'name', 'surname', 'patronymic', 'age', 'gender', 'nationality'],
        ])
        ->assertJsonPath(path: 'data.name', expect: 'Ivan');

    $this->assertDatabaseHas(User::class, $data);

    $userId = $response->json(key: 'data.id');

    expect(Cache::tags(names: [UserCacheService::TAG])->has("user:id-$userId"))->toBeTrue();
});

it('rejects storing user when required fields are missing', function (): void {
    $this->post(uri: route(name: 'users.store'), data: ['name' => 'Ivan'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['surname']);
});

it('rejects storing user with invalid gender', function (): void {
    $this->post(uri: route(name: 'users.store'), data: [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'gender' => 'unknown',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['gender']);
});

it(description: 'Updates user by given data', closure: function () {
    $user = User::factory()->create();

    $data = [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 10,
        'gender' => Gender::Male->value,
        'nationality' => 'RU',
    ];

    $userId = $user->id;

    $response = $this->put(uri: route(name: 'users.update', parameters: $userId), data: $data)
        ->assertOk();

    expect(value: $response->json(key: 'data'))->toBe(['id' => $userId] + $data);
});

it('rejects updating user with invalid data', function (): void {
    $user = User::factory()->create();

    $this->put(uri: route(name: 'users.update', parameters: $user->id), data: [
        'name' => 'I',
        'surname' => 'Ivanov',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});

it('returns 404 when updating a non-existent user', function (): void {
    $this->put(uri: route(name: 'users.update', parameters: 999999), data: [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
    ])->assertNotFound();
});

it('updates user cache when updating a user', function (): void {
    $user = User::factory()->create();

    $cacheKey = "user:id-{$user->id}";

    expect(Cache::tags([UserCacheService::TAG])->get($cacheKey)['name'])->toBe($user->name);

    $this->put(uri: route(name: 'users.update', parameters: $user->id), data: [
        'name' => 'Ivan',
        'surname' => 'Ivanov',
        'patronymic' => 'Ivanovich',
        'age' => 10,
        'gender' => Gender::Male->value,
        'nationality' => 'RU',
    ])->assertOk();

    expect(Cache::tags([UserCacheService::TAG])->get($cacheKey)['name'])->toBe('Ivan');
});

it(description: 'Delete specific user', closure: function () {
    $people = User::factory()->count(2)->create();

    $response = $this->delete(
        uri: route(name: 'users.destroy', parameters: $people->first()->id)
    );

    $this->assertDatabaseCount(User::class, count: 1);

    $response->assertNoContent();
});

it('returns 404 when deleting a non-existent user', function (): void {
    $this->delete(uri: route(name: 'users.destroy', parameters: 999999))
        ->assertNotFound();
});

it('clears user cache when deleting a user', function (): void {
    $user = User::factory()->create();

    $cacheKey = "user:id-{$user->id}";

    expect(Cache::tags([UserCacheService::TAG])->has($cacheKey))->toBeTrue();

    $this->delete(uri: route(name: 'users.destroy', parameters: $user->id))
        ->assertNoContent();

    expect(Cache::tags([UserCacheService::TAG])->has($cacheKey))->toBeFalse();
});
