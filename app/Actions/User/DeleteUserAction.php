<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Repositories\UserRepository;

class DeleteUserAction
{
    public function __construct(private readonly UserRepository $peopleRepository)
    {
    }

    public function execute(int $id): void
    {
        $this->peopleRepository->deleteById($id);
    }
}
