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

    public function __construct(private readonly UserRepository $userRepository)
    {
    }

    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator
    {
        $perPageCount = UserRepository::DEFAULT_LIST_PAGINATION_PER_PAGE;

        $cached = Cache::tags(names: [static::TAG])->remember(
            key: "users:page-$query->page:per-page-$perPageCount",
            ttl: static::TTL_DEFAULT_IN_SECONDS,
            callback: function () use ($query): array {
                $paginator = $this->userRepository->getPaginatedList($query);

                return [
                    'items' => $paginator->getCollection()->map->toArray()->all(),
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                ];
            },
        );

        return new LengthAwarePaginator(
            items: $cached['items'],
            total: $cached['total'],
            perPage: $cached['per_page'],
            currentPage: $cached['current_page'],
        );
    }

    public function updateOrCreate(User $user): array
    {
        $userData = $user->toArray();

        Cache::tags(names: [static::TAG])->put(
            key: "user:id-{$user['id']}",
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
}
