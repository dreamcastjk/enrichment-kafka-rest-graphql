<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\Gender;

class UserData extends BaseUserData
{
    public int $age;

    public Gender $gender;

    public string $nationality;
}
