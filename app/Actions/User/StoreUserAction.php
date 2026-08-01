<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\DTO\UserData;
use App\DTO\BaseUserData;
use App\Repositories\UserRepository;

class StoreUserAction
{
    public function __construct(
        private readonly UserRepository $repository,
        private readonly GetFullUserDataAction $getFullUserDataAction
    ) {}

    public function execute(UserData $data): User
    {
        $fullData = $this->getFullUserDataAction->execute($data);

        return $this->repository->store($fullData);
    }
}
