<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return fake()->randomElement([
            ['dept_id' => 'HR', 'dept_name' => 'Human Resources'],
            ['dept_id' => 'OPS', 'dept_name' => 'Operations'],
            ['dept_id' => 'PB', 'dept_name' => 'Payroll & Billing'],
            ['dept_id' => 'ADM', 'dept_name' => 'National Admin Team'],
        ]);
    }
}