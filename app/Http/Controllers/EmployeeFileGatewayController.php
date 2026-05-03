<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class EmployeeFileGatewayController extends Controller
{
    public function index($userId)
    {
        try {
            $baseUrl = config('services.employee_file.url');

            $response = Http::timeout(5)->get($baseUrl . "/api/employee-file-records/user/{$userId}");

            if (!$response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'code' => 502,
                    'message' => 'Invalid response from employee file microservice',
                    'data' => null
                ], 502);
            }

            return response()->json($response->json(), $response->status());

        } catch (ConnectionException $e) {
            return response()->json([
                'status' => 'error',
                'code' => 503,
                'message' => 'Employee file microservice is unavailable',
                'data' => null
            ], 503);
        }
    }

    public function store(Request $request, $userId)
    {
        try {
            $baseUrl = config('services.employee_file.url');

            $payload = $request->all();
            $payload['userId'] = (int) $userId;

            $response = Http::timeout(5)->post($baseUrl . "/api/employee-file-records", $payload);

            if (!$response->successful()) {
                return response()->json([
                    'status' => 'error',
                    'code' => 502,
                    'message' => 'Invalid response from employee file microservice',
                    'data' => $response->json()
                ], 502);
            }

            return response()->json($response->json(), $response->status());

        } catch (ConnectionException $e) {
            return response()->json([
                'status' => 'error',
                'code' => 503,
                'message' => 'Employee file microservice is unavailable',
                'data' => null
            ], 503);
        }
    }
}
