<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\DTO\UserData;
use App\Repositories\UserRepository;

class UpdateUserAction
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function execute(User $user, UserData $data): User
    {
        $this->userRepository->update(id: $user->id, data: $data);

        return $user->refresh();
    }
}
