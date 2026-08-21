<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\DTO\UserData;
use App\DTO\Query\UserSearchQuery;
use App\Contracts\HasRepositoryModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\UserRepository as UserRepositoryContract;

class UserRepository implements HasRepositoryModel, UserRepositoryContract
{
    public function getModel(): string
    {
        return User::class;
    }

    public function getBaseQuery(): Builder
    {
        return $this->getModel()::query();
    }

    public function getPaginatedList(UserSearchQuery $query): LengthAwarePaginator
    {
        $listQuery = $this->getBaseQuery()
            ->when(value: ! is_null($query->name), callback: static function (Builder $builder) use ($query): void {
                $builder->whereRaw(
                    sql: "CONCAT_WS(' ', name, surname, patronymic) ILIKE ?",
                    bindings: ["%$query->name%"]
                );
            })
            ->when(value: ! is_null($query->age), callback: static function (Builder $builder) use ($query): void {
                $builder->where('age', $query->age);
            })
            ->when(value: ! is_null($query->gender), callback: static function (Builder $builder) use ($query): void {
                $builder->where('gender', $query->gender->value);
            })
            ->when(value: ! is_null($query->nationality), callback: static function (Builder $builder) use ($query): void {
                $builder->where('nationality', $query->nationality);
            });

        return $listQuery->paginate(perPage: static::DEFAULT_LIST_PAGINATION_PER_PAGE);
    }

    public function store(UserData $data): User
    {
        return $this->getBaseQuery()->create(attributes: $data->toArray());
    }

    public function updateById(int $id, UserData $data): void
    {
        $this->getBaseQuery()->where('id', $id)->update($data->toArray());
    }

    public function update(User $user, UserData $data): void
    {
        $user->update($data->toArray());
    }

    public function findById(int $id): Model|Collection|null
    {
        return $this->getBaseQuery()->findOrFail($id);
    }

    public function delete(User $user): void
    {
        $user->delete();
    }
}
