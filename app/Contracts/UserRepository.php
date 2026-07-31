<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\UserData;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepository
{
    public function getPaginatedList(): LengthAwarePaginator;

    public function store(UserData $data): void;

    public function deleteById(int $id): void;
}
