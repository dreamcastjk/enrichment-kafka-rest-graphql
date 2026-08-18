<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\User;

use App\DTO\Query\UserSearchQuery;
use App\Http\Resources\UserResource;
use App\Actions\User\GetUserPaginatedListAction;

final readonly class UsersQuery
{
    public function __construct(private GetUserPaginatedListAction $action)
    {
    }

    public function __invoke(mixed $_, array $args): array
    {
        $query = UserSearchQuery::from([...$args, 'page' => data_get(target: $args, key: 'page', default: 1)]);

        $usersListPaginator = $this->action->execute($query);

        return UserResource::collection($usersListPaginator)->response()->getData(assoc: true);
    }
}
