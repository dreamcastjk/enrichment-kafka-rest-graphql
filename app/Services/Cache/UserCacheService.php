<?php

declare(strict_types=1);

namespace App\Services\Cache;

use App\Models\User;
use App\DTO\Query\UserSearchQuery;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\Services\Cache\UserCacheServiceContract;

class UserCacheService implements UserCacheServiceContract
{
    public const string TAG = 'users';

    private const TTL_DEFAULT_IN_SECONDS = 3600;

    private const string CACHE_KEY_USER = "user:id-%d";

    private const string CACHE_KEY_PAGINATED_LIST = "users:page-%d:per-page-%d";

    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator
    {
        $perPageCount = UserRepository::DEFAULT_LIST_PAGINATION_PER_PAGE;

        $usersListData = Cache::tags(names: [static::TAG])->remember(
            key: $this->getPaginatedListKey($query->page, $perPageCount),
            ttl: static::TTL_DEFAULT_IN_SECONDS,
            callback: function () use ($query): array {
                $usersList = $this->userRepository->getPaginatedList($query);

                return [
                    'items' => $usersList->getCollection()->map->toArray()->all(),
                    'total' => $usersList->total(),
                    'per_page' => $usersList->perPage(),
                    'current_page' => $usersList->currentPage(),
                ];
            },
        );

        return new LengthAwarePaginator(
            items: data_get($usersListData, 'items'),
            total: data_get($usersListData, 'total'),
            perPage: data_get($usersListData, 'per_page'),
            currentPage: data_get($usersListData, 'current_page'),
        );
    }

    public function updateOrCreate(User $user): array
    {
        $userData = $user->toArray();

        Cache::tags(names: [static::TAG])->put(
            key: $this->getUserKey(id: data_get(target: $user, key: 'id')),
            value: $user,
            ttl: static::TTL_DEFAULT_IN_SECONDS
        );

        return $userData;
    }

    public function delete(User $user): void
    {
        Cache::tags(names: [static::TAG])->forget(key: "user:id-{$user->id}");
    }

    public function flushAll(): void
    {
        Cache::tags(names: [self::TAG])->flush();
    }

    private function getPaginatedListKey(int $page, int $perPage): string
    {
        return sprintf(static::CACHE_KEY_PAGINATED_LIST, $page, $perPage);
    }

    private function getUserKey(int $id): string
    {
        return sprintf(static::CACHE_KEY_USER, $id);
    }
}
