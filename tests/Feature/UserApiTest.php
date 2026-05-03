<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\EmploymentDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::create([
            'dept_id' => 'OPS',
            'dept_name' => 'Operations',
        ]);
    }

    public function test_it_retrieves_all_users(): void
    {
        $users = User::factory()->count(3)->create([
            'dept_id' => $this->department->dept_id,
        ]);

        foreach ($users as $user) {
            EmploymentDetail::create([
                'user_id' => $user->user_id,
                'hire_date' => '2024-01-01',
                'termination_date' => null,
            ]);
        }

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'Users retrieved successfully',
            ])
            ->assertJsonCount(3, 'data');
    }

    public function test_it_retrieves_a_single_user_by_id(): void
    {
        $user = User::factory()->create([
            'dept_id' => $this->department->dept_id,
        ]);

        EmploymentDetail::create([
            'user_id' => $user->user_id,
            'hire_date' => '2024-01-01',
            'termination_date' => null,
        ]);

        $response = $this->getJson("/api/users/{$user->user_id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'User retrieved successfully',
                'data' => [
                    'user_id' => $user->user_id,
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                    'email' => $user->email,
                    'role' => $user->role,
                    'dept_id' => $user->dept_id,
                ]
            ]);
    }

    public function test_it_returns_404_when_user_not_found(): void
    {
        $response = $this->getJson('/api/users/9999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'code' => 404,
                'message' => 'User not found',
                'data' => null,
            ]);
    }

    public function test_it_creates_a_new_user_with_employment_details(): void
    {
        $payload = [
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@example.com',
            'role' => 'Account Manager',
            'dept_id' => 'OPS',
            'hire_date' => '2024-01-15',
            'termination_date' => null,
        ];

        $response = $this->postJson('/api/users', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'code' => 201,
                'message' => 'User created successfully',
            ])
            ->assertJsonStructure([
                'data' => [
                    'user_id',
                    'firstname',
                    'lastname',
                    'email',
                    'role',
                    'dept_id',
                    'department',
                    'employment_detail',
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'dept_id' => 'OPS',
        ]);

        $this->assertDatabaseHas('employment_details', [
            'hire_date' => '2024-01-15',
            'termination_date' => null,
        ]);
    }

    public function test_it_validates_required_fields_on_store(): void
    {
        $response = $this->postJson('/api/users', [
            'lastname' => 'Doe',
            'email' => 'john@example.com',
            'role' => 'Account Manager',
            'dept_id' => 'OPS',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['firstname', 'hire_date']);
    }

    public function test_it_updates_user_and_employment_details(): void
    {
        $user = User::factory()->create([
            'dept_id' => $this->department->dept_id,
            'email' => 'original@example.com',
        ]);

        EmploymentDetail::create([
            'user_id' => $user->user_id,
            'hire_date' => '2024-01-01',
            'termination_date' => null,
        ]);

        $response = $this->putJson("/api/users/{$user->user_id}", [
            'firstname' => 'Updated',
            'hire_date' => '2024-01-01',
            'termination_date' => '2025-01-01',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'User updated successfully',
                'data' => [
                    'firstname' => 'Updated',
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'user_id' => $user->user_id,
            'firstname' => 'Updated',
        ]);

        $this->assertDatabaseHas('employment_details', [
            'user_id' => $user->user_id,
            'termination_date' => '2025-01-01',
        ]);
    }

    public function test_it_deletes_a_user(): void
    {
        $user = User::factory()->create([
            'dept_id' => $this->department->dept_id,
        ]);

        EmploymentDetail::create([
            'user_id' => $user->user_id,
            'hire_date' => '2024-01-01',
            'termination_date' => null,
        ]);

        $response = $this->deleteJson("/api/users/{$user->user_id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'User deleted successfully',
                'data' => null,
            ]);

        $this->assertDatabaseMissing('users', [
            'user_id' => $user->user_id,
        ]);

        $this->assertDatabaseMissing('employment_details', [
            'user_id' => $user->user_id,
        ]);
    }
}