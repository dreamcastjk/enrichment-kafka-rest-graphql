<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\PeopleData;
use Illuminate\Pagination\LengthAwarePaginator;

interface PeopleRepository
{
    public function getPaginatedList(): LengthAwarePaginator;

    public function store(PeopleData $data): void;

    public function deleteById(int $id): void;
}
