<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookingEngineService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly BookingEngineService $engine)
    {
    }

    public function register(Request $request): JsonResponse
    {
        try {
            $name = (string) $request->input('name', '');
            $phone = (string) $request->input('phone_number', '');
            $password = (string) $request->input('password', '');
            $confirm = (string) $request->input('password_confirmation', '');

            if ($password !== $confirm) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfirmasi password tidak cocok.',
                ], 422);
            }

            $customer = $this->engine->registerCustomer($name, $phone, $password);
            $token = $customer->createToken('customer-web')->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone_number' => $customer->phone_number,
                ],
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $phone = (string) $request->input('phone_number', '');
            $password = (string) $request->input('password', '');

            $customer = $this->engine->authenticateCustomer($phone, $password);
            $token = $customer->createToken('customer-web')->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'phone_number' => $customer->phone_number,
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $customer = $request->user();

        return response()->json([
            'success' => true,
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone_number' => $customer->phone_number,
                'created_at' => $customer->created_at?->toIso8601String(),
            ],
        ]);
    }
}
