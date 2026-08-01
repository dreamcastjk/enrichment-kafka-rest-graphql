<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\Gender;
use Spatie\LaravelData\Optional;

class UserData extends BaseUserData
{
    public Optional|int $age;

    public Optional|Gender $gender;

    public Optional|string $nationality;
}
