<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookingEngineService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private readonly BookingEngineService $engine)
    {
    }

    public function acquireLock(Request $request): JsonResponse
    {
        $courtId = (int) $request->input('court_id', 0);
        $date = trim((string) $request->input('date', ''));
        $hour = (int) $request->input('hour', 0);
        $token = trim((string) $request->input('token', ''));

        if (!$courtId || !$date || !$hour || !$token) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter tidak lengkap.',
            ], 400);
        }

        try {
            $result = $this->engine->acquireLock($courtId, $date, $hour, $token);
            $statusCode = $result['success'] ? 200 : ($result['statusCode'] ?? 409);

            return response()->json($result, $statusCode);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function releaseLock(Request $request): JsonResponse
    {
        $courtId = (int) $request->input('court_id', 0);
        $date = trim((string) $request->input('date', ''));
        $hour = (int) $request->input('hour', 0);
        $token = trim((string) $request->input('token', ''));

        $released = $this->engine->releaseLock($courtId, $date, $hour, $token);

        return response()->json([
            'success' => $released,
        ]);
    }

    public function confirmPayment(Request $request): JsonResponse
    {
        $customerUser = $request->user();
        $courtId = (int) $request->input('court_id', 0);
        $date = trim((string) $request->input('date', ''));
        $hour = (int) $request->input('hour', 0);
        $customerName = trim((string) $request->input('customer_name', $customerUser->name));
        $phone = trim((string) $request->input('phone_number', $customerUser->phone_number));
        $token = trim((string) $request->input('token', ''));
        $method = trim((string) $request->input('payment_method', 'QRIS'));

        if (!$courtId || !$date || !$hour || !$customerName || !$token) {
            return response()->json([
                'success' => false,
                'message' => 'Data formulir tidak lengkap.',
            ], 400);
        }

        try {
            $booking = $this->engine->confirmOnlinePayment(
                $courtId,
                $date,
                $hour,
                $customerName,
                $phone,
                $token,
                $method,
                (int) $customerUser->id
            );

            return response()->json([
                'success' => true,
                'data' => $booking,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);
        }
    }

    public function ticket(string $code): JsonResponse
    {
        $ticket = $this->engine->getTicketByCode(trim($code));
        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => "Kode booking {$code} tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ticket,
        ]);
    }

    public function myBookings(Request $request): JsonResponse
    {
        $customer = $request->user();

        return response()->json([
            'success' => true,
            'profile' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone_number' => $customer->phone_number,
                'created_at' => $customer->created_at?->toIso8601String(),
            ],
            'bookings' => $this->engine->getCustomerBookings((int) $customer->id),
        ]);
    }
}
