<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\User;
use App\DTO\UserData;
use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepository
{
    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator;

    public function store(UserData $data): User;

    public function update(int $id, UserData $data): void;

    public function deleteById(int $id): void;
}
