<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Illuminate\Http\Resources\Json\JsonResource;

#[OA\Schema(
    schema: 'UserResource',
    title: 'User',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Ivan'),
        new OA\Property(property: 'surname', type: 'string', example: 'Ivanov'),
        new OA\Property(property: 'patronymic', type: 'string', example: 'Ivanovich', nullable: true),
        new OA\Property(property: 'age', type: 'integer', example: 34, nullable: true),
        new OA\Property(property: 'gender', type: 'string', example: 'male', nullable: true, enum: ['male', 'female']),
        new OA\Property(property: 'nationality', type: 'string', example: 'RU', nullable: true),
    ],
)]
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
