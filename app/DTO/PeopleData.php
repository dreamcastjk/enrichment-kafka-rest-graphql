<?php

declare(strict_types=1);

namespace App\DTO;

use App\Enums\Gender;

class PeopleData extends BasePeopleData
{
    public int $age;

    public Gender $gender;

    public string $nationality;
}
