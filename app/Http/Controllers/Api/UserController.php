<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmploymentDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with(['department', 'employmentDetail'])->get();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Users retrieved successfully',
            'data' => $users,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|string|max:100',
            'dept_id' => 'required|exists:departments,dept_id',
            'hire_date' => 'required|date',
            'termination_date' => 'nullable|date|after_or_equal:hire_date',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'firstname' => $validated['firstname'],
                'lastname' => $validated['lastname'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'dept_id' => $validated['dept_id'],
            ]);

            EmploymentDetail::create([
                'user_id' => $user->user_id,
                'hire_date' => $validated['hire_date'],
                'termination_date' => $validated['termination_date'] ?? null,
            ]);

            return $user->load(['department', 'employmentDetail']);
        });

        return response()->json([
            'status' => 'success',
            'code' => 201,
            'message' => 'User created successfully',
            'data' => $user,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with(['department', 'employmentDetail'])->find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => 'User not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'User retrieved successfully',
            'data' => $user,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::with('employmentDetail')->find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => 'User not found',
                'data' => null,
            ], 404);
        }

        $validated = $request->validate([
            'firstname' => 'sometimes|required|string|max:50',
            'lastname' => 'sometimes|required|string|max:50',
            'email' => 'sometimes|required|email|unique:users,email,' . $id . ',user_id',
            'role' => 'sometimes|required|string|max:100',
            'dept_id' => 'sometimes|required|exists:departments,dept_id',
            'hire_date' => 'sometimes|required|date',
            'termination_date' => 'sometimes|nullable|date|after_or_equal:hire_date',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $userData = array_filter([
                'firstname' => $validated['firstname'] ?? null,
                'lastname' => $validated['lastname'] ?? null,
                'email' => $validated['email'] ?? null,
                'role' => $validated['role'] ?? null,
                'dept_id' => $validated['dept_id'] ?? null,
            ], fn($value) => !is_null($value));

            if (!empty($userData)) {
                $user->update($userData);
            }

            $employmentData = [];
            
            if (array_key_exists('hire_date', $validated)) {
                $employmentData['hire_date'] = $validated['hire_date'];
            }

            if (array_key_exists('termination_date', $validated)) {
                $employmentData['termination_date'] = $validated['termination_date'];
            }

            if (!empty($employmentData)) {
                $user->employmentDetail()->updateOrCreate(
                    ['user_id' => $user->user_id],
                    $employmentData
                );
            }
        });

        $user->load(['department', 'employmentDetail']);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'User updated successfully',
            'data' => $user,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => 'User not found',
                'data' => null
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'User deleted successfully',
            'data' => null,
        ], 200);
    }
}
