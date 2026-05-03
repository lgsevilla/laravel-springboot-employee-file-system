<?php

namespace Database\Factories;

use App\Models\EmploymentDetail;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmploymentDetailFactory extends Factory
{
    protected $model = EmploymentDetail::class;

    public function definition(): array
    {
        $hireDate = fake()->dateTimeBetween('-5 years', 'now');
        $terminated = fake()->boolean(25);

        return [
            'user_id' => User::factory(),
            'hire_date' => $hireDate->format('Y-m-d'),
            'termination_date' => $terminated
                ? fake()->dateTimeBetween($hireDate, 'now')->format('Y-m-d')
                : null,
        ];
    }
}