<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Repositories\UserRepository;

class DeleteUserAction
{
    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function execute(int $id): void
    {
        $this->userRepository->deleteById($id);
    }
}
