<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Gender;
use OpenApi\Attributes as OA;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;


#[OA\Schema(
    schema: 'UserRequest',
    title: 'User request body',
    required: ['name', 'surname'],
    properties: [
        new OA\Property(property: 'name', type: 'string', example: 'Ivan', maxLength: 255, minLength: 2),
        new OA\Property(property: 'surname', type: 'string', example: 'Ivanov', maxLength: 255, minLength: 2),
        new OA\Property(property: 'patronymic', type: 'string', example: 'Ivanovich', nullable: true, maxLength: 255, minLength: 2),
        new OA\Property(
            property: 'age',
            description: 'Если не передано - будет автоматически определено через внешний сервис (Agify)',
            type: 'integer',
            example: 34,
            nullable: true,
            maximum: 150,
            minimum: 1,
        ),
        new OA\Property(
            property: 'gender',
            description: 'Если не передано - будет автоматически определено через внешний сервис (Genderize)',
            type: 'string',
            example: 'male',
            nullable: true,
            enum: ['male', 'female'],
        ),
        new OA\Property(
            property: 'nationality',
            description: 'Если не передано - будет автоматически определено через внешний сервис (Nationalize)',
            type: 'string',
            example: 'RU',
            nullable: true,
        ),
    ],
)]
class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'surname' => ['required', 'string', 'min:2', 'max:255'],
            'patronymic' => ['nullable', 'string', 'min:2', 'max:255'],
            'age' => ['nullable', 'integer', 'min:1', 'max:150'],
            'gender' => ['nullable', new Enum(type: Gender::class)],
            'nationality' => ['nullable', 'string'],
        ];
    }
}
