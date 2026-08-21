<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\DTO\UserData;
use App\Contracts\UserRepository;

class StoreUserAction
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly EnrichUserDataAction $enrichUserDataAction
    ) {}

    public function execute(UserData $data): User
    {
        $enrichedData = $this->enrichUserDataAction->execute($data);

        return $this->userRepository->store($enrichedData);
    }
}
