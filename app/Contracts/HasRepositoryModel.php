<?php

declare(strict_types=1);

namespace App\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface HasRepositoryModel
{
    public function getModel(): string;

    public function getBaseQuery(): Builder;
}
