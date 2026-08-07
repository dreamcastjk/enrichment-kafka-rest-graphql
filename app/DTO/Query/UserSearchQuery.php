<?php

declare(strict_types=1);

namespace App\DTO\Query;

use App\Enums\Gender;
use Spatie\LaravelData\Data;

class UserSearchQuery extends Data
{
    public ?string $name;
    public ?int $age;
    public ?Gender $gender;
    public ?string $nationality;
}
