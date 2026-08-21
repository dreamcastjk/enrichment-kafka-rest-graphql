<?php

declare(strict_types=1);

use App\Models\User;
use App\DTO\UserData;
use App\Enums\Gender;
use App\Contracts\UserRepository;
use App\Actions\User\UpdateUserAction;

it('Updated existing user with provided data', function (): void {
    $user = User::factory()->make();

    $data = UserData::from([
        'name' => fake()->name(),
        'surname' => fake()->name(),
        'patronymic' => fake()->name(),
        'age' => fake()->numberBetween(1, 99),
        'nationality' => fake()->name(),
        'gender' => fake()->randomElement(Gender::getList(asArray: true)),
    ]);

    $userRepositoryMock = $this->mock(UserRepository::class);
    $userRepositoryMock->shouldReceive('update')->with($user, $data)->once();

    $updatedUser = $this->app->make(UpdateUserAction::class)->execute($user, $data);

    $userRepositoryMock->shouldHaveReceived('update')->with($user, $data)->once();
});
