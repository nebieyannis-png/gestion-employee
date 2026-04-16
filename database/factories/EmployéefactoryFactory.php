<?php

namespace Database\Factories;

use App\Models\Employée;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    /**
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
