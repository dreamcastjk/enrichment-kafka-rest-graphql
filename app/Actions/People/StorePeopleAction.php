<?php

declare(strict_types=1);

namespace App\Actions\People;

use App\DTO\PeopleData;
use App\Repositories\People\PeopleRepository;

class StorePeopleAction
{
    public function __construct(private readonly PeopleRepository $repository)
    {
    }

    public function execute(PeopleData $data): void
    {
        $this->repository->store($data);
    }
}
