<?php

declare(strict_types=1);

use App\Models\User;
use App\DTO\UserData;
use App\Enums\Gender;
use App\Contracts\UserRepository;
use App\Actions\User\StoreUserAction;

test('stores user by provided data', function (): void {
    Http::preventStrayRequests();

    $userRepositoryMock = $this->mock(UserRepository::class);

    $data = UserData::from([
        'name' => fake()->name(),
        'surname' => fake()->name(),
        'patronymic' => fake()->name(),
        'age' => fake()->numberBetween(1, 99),
        'nationality' => fake()->name(),
        'gender' => fake()->randomElement(Gender::getList(asArray: true)),
    ]);

    $storedUser = User::factory()->make($data->toArray());

    $userRepositoryMock->shouldReceive('store')
        ->once()
        ->with(Mockery::type(UserData::class))
        ->andReturn($storedUser);

    $user = $this->app->make(StoreUserAction::class)->execute($data);

    $userRepositoryMock->shouldHaveReceived('store')->once();

    expect($user)->toBe($storedUser);
});
