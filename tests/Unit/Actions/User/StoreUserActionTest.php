<?php

declare(strict_types=1);

use App\Models\User;
use App\DTO\UserData;
use App\Enums\Gender;
use App\Contracts\UserRepository;
use App\Actions\User\StoreUserAction;

test('Stores user by provided data', function (): void {
    $userRepositoryMock = $this->mock(UserRepository::class);

    $data = UserData::from([
        'name' => fake()->name(),
        'surname' => fake()->name(),
        'patronymic' => fake()->name(),
        'age' => fake()->numberBetween(1, 99),
        'nationality' => fake()->name(),
        'gender' => fake()->randomElement(Gender::getList(asArray: true)),
    ]);

    $action = $this->app->make(StoreUserAction::class);

    $user = $action->execute($data);

    $repositoryReturnedUser = User::withoutEvents(fn (): User => User::factory()->create(attributes: $data->toArray()));

    $userRepositoryMock->shouldReceive('store')->with($data)->andReturn($repositoryReturnedUser);

    expect($user->except(attributes: ['id', 'password', 'remember_token']))
        ->toEqual($repositoryReturnedUser->except(attributes: [
            'id',
            'password',
            'remember_token',
            'email',
            'email_verified_at',
        ]));
});
