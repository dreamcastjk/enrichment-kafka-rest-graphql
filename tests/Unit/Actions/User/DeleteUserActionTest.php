<?php

declare(strict_types=1);

use App\Models\User;
use App\Contracts\UserRepository;
use App\Actions\User\DeleteUserAction;

test('Deletes provided user', function (): void {
    $userRepositoryMock = $this->mock(UserRepository::class);

    $user = User::factory()->make();

    $userRepositoryMock->shouldReceive('delete')->with($user)->once();

    $action = $this->app->make(DeleteUserAction::class, [$userRepositoryMock]);
    $action->execute($user);

    $userRepositoryMock->shouldHaveReceived('delete')->with($user)->once();
});
