<?php

namespace Database\Factories;

use App\Models\Employée;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "nom" =>$this->faker->lastName(),
            "prenom" =>$this->faker->firstName(),
            "email" =>$this->faker->unique()->safeEmail(),
            "poste" =>$this->faker->jobTitle(),
            "salaire" =>$this->faker->numberBetween(1000, 5000)
        ];
    }
}
