<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\Gender;
use App\Models\People;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<People>
 */
class PeopleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'surname' => fake()->word(),
            'patronymic' => fake()->word(),
            'age' => $this->faker->numberBetween(1, 100),
            'gender' => fake()->randomElement(Gender::getList(asArray: true)),
            'nationality' => fake()->word(),
        ];
    }
}
