<?php

declare(strict_types=1);

namespace App\Repositories\People;

use App\Models\People;
use App\DTO\PeopleData;
use App\Contracts\HasRepositoryModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\PeopleRepository as PeopleRepositoryContract;

class PeopleRepository implements HasRepositoryModel, PeopleRepositoryContract
{
    private const int DEFAULT_LIST_PAGINATION_PER_PAGE = 5;

    public function getModel(): string
    {
        return People::class;
    }

    public function getBaseQuery(): Builder
    {
        return $this->getModel()::query();
    }

    public function getPaginatedList(): LengthAwarePaginator
    {
        return $this->getBaseQuery()->paginate(perPage: static::DEFAULT_LIST_PAGINATION_PER_PAGE);
    }

    public function store(PeopleData $data): void
    {
        $this->getBaseQuery()->create(attributes: $data->toArray());
    }

    public function deleteById(int $id): void
    {
        $this->getBaseQuery()->where('id', $id)->delete();
    }
}
