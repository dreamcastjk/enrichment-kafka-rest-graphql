<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'name' => $this->resource['name'],
            'surname' => $this->resource['surname'],
            'patronymic' => $this->resource['patronymic'],
            'age' => $this->resource['age'],
            'gender' => $this->resource['gender'],
            'nationality' => $this->resource['nationality'],
        ];
    }
}
