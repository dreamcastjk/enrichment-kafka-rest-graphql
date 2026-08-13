<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Repositories\UserRepository;

class DeleteUserAction
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function execute(User $user): void
    {
        $this->userRepository->deleteById($user->id);
    }
}
