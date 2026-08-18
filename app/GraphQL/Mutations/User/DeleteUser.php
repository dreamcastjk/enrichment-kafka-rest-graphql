<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations\User;

use App\Actions\User\DeleteUserAction;
use App\Contracts\UserRepository as UserRepositoryContract;

final readonly class DeleteUser
{
    public function __construct(private DeleteUserAction $action, private UserRepositoryContract $userRepository)
    {
    }

    public function __invoke(mixed $_, array $args): void
    {
        $user = $this->userRepository->findById(id: data_get($args, key: 'id'));

        $this->action->execute($user->id);
    }
}
