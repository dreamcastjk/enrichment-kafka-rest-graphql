<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Gender;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;

class UserListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string'],
            'age' => ['nullable', 'numeric:', 'min:1', 'max:100'],
            'gender' => ['nullable', 'string', new Enum(type: Gender::class)],
            'nationality' => ['nullable', 'string'],
        ];
    }
}
