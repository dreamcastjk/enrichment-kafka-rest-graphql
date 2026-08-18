<?php

declare(strict_types=1);

namespace App\DTO\Query;

use App\Enums\Gender;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class UserSearchQuery extends Data
{
    public ?string $name;

    public ?int $age;

    public ?Gender $gender;

    public ?string $nationality;

    public Optional|int $page = 1;
}
