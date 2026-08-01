<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\DTO\UserData;
use App\Contracts\HasRepositoryModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\UserRepository as UserRepositoryContract;

class UserRepository implements HasRepositoryModel, UserRepositoryContract
{
    private const int DEFAULT_LIST_PAGINATION_PER_PAGE = 5;

    public function getModel(): string
    {
        return User::class;
    }

    public function getBaseQuery(): Builder
    {
        return $this->getModel()::query();
    }

    public function getPaginatedList(): LengthAwarePaginator
    {
        return $this->getBaseQuery()->paginate(perPage: static::DEFAULT_LIST_PAGINATION_PER_PAGE);
    }

    public function store(UserData $data): User
    {
        return $this->getBaseQuery()->create(attributes: $data->toArray());
    }

    public function update(int $id, UserData $data): void
    {
        $this->getBaseQuery()->where('id', $id)->update($data->toArray());
    }

    public function deleteById(int $id): void
    {
        $this->getBaseQuery()->where('id', $id)->delete();
    }
}
