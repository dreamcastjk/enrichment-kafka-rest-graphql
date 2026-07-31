<?php

declare(strict_types=1);

namespace App\DTO;

use Spatie\LaravelData\Data;

class BaseUserData extends Data
{
    public string $name;

    public string $surname;

    public string|null $patronymic;
}
