<?php

declare(strict_types=1);

namespace App\Contracts\Services\Cache;

use App\Models\User;
use App\DTO\Query\UserSearchQuery;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserCacheServiceContract
{
    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator;

    public function updateOrCreate(User $user): array;

    public function delete(User $user): void;

    public function flushAll(): void;

    public function getPaginatedListKey(int $page, int $perPage): string;

    public function getUserKey(int $id): string;
}
