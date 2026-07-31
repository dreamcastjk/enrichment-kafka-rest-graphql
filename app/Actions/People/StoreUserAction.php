<?php

declare(strict_types=1);

namespace App\Actions\People;

use App\DTO\UserData;
use App\Repositories\UserRepository;

class StoreUserAction
{
    public function __construct(private readonly UserRepository $repository)
    {
    }

    public function execute(UserData $data): void
    {
        $this->repository->store($data);
    }
}
