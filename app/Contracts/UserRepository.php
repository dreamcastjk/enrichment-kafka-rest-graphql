<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\User;
use App\DTO\UserData;
use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepository
{
    public const int DEFAULT_LIST_PAGINATION_PER_PAGE = 5;

    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator;

    public function store(UserData $data): User;

    public function update(User $User, UserData $data): void;

    public function delete(User $user): void;
}
