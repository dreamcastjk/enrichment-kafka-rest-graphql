<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface PeopleRepository
{
    public function getPaginatedList(): LengthAwarePaginator;

    public function deleteById(int $id): void;
}
