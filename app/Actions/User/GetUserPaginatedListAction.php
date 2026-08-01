<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class GetUserPaginatedListAction
{
    public function __construct(private readonly UserRepository $peopleRepository)
    {
    }

    public function execute(): LengthAwarePaginator
    {
        return $this->peopleRepository->getPaginatedList();
    }
}
