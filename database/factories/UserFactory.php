<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'firstname' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement([
                'Account Manager',
                'Recruiter',
                'Payroll Specialist',
                'HR Generalist',
            ]),
            'dept_id' => fake()->randomElement(['HR', 'OPS', 'PB', 'ADM']),
        ];
    }
}