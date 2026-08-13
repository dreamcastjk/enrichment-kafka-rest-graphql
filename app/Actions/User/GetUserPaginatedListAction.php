<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\Services\Cache\UserCacheServiceContract;

class GetUserPaginatedListAction
{
    public function __construct(private readonly UserCacheServiceContract $userCacheService)
    {
    }

    public function execute(UserSearchQuery $query): LengthAwarePaginator
    {
        return $this->userCacheService->getPaginatedList($query);
    }
}
