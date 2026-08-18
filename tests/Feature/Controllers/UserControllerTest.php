<?php

declare(strict_types=1);

use App\Models\User;
use App\Enums\Gender;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\UserCacheService;
use App\Services\Client\AgifyUserClient;
use App\Services\Client\GenderizeUserClient;
use App\Services\Client\NationalizeUserClient;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test(description: 'Getting success paginated list of users', closure: function () {
    $users = User::factory(count: 10)->create();

    $queryParameters = [
        'name' => $users->first()->name,
        'age' => $users->first()->age,
        'gender' => $users->first()->gender,
        'nationality' => $users->first()->nationality,
    ];

    $response = $this->get(uri: route(name: 'users.index', parameters: $queryParameters));

    $response->assertOk();
});

it(description: 'Delete specific user', closure: function () {
    $people = User::factory()->count(2)->create();

    $response = $this->delete(
        uri: route(name: 'users.destroy', parameters: $people->first()->id)
    );

    $this->assertDatabaseCount(User::class, count: 1);

    $response->assertNoContent();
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

    Http::fake([
        $this->app->make(AgifyUserClient::class)->getUrl()."?name={$data['name']}" => Http::response(body: ['age' => 99]),
        $this->app->make(GenderizeUserClient::class)->getUrl()."?name={$data['name']}" => Http::response(body: ['gender' => Gender::Male->value]),
        $this->app->make(NationalizeUserClient::class)->getUrl()."?name={$data['name']}" => Http::response(body: [
            'country' => [
                [
                    'country_id' => 'RU',
                ],
            ],
        ]),
    ]);

    $response = $this->post(uri: route(name: 'users.store'), data: $data);

    $response->assertCreated();

    $this->assertDatabaseHas(User::class, $data);

    $userId = $response->json(key: 'data.id');

    expect(Cache::tags(names: [UserCacheService::TAG])->has("user:id-$userId"))->toBeTrue();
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
