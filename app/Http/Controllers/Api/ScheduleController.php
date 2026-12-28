<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BookingEngineService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(private readonly BookingEngineService $engine)
    {
    }

    public function courts(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->engine->getCourts(),
        ]);
    }

    public function schedule(Request $request): JsonResponse
    {
        try {
            $courtId = (int) $request->query('court_id', 1);
            $date = trim((string) $request->query('date', date('Y-m-d')));
            $data = $this->engine->getDaySchedule($courtId, $date);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function daysSummary(Request $request): JsonResponse
    {
        $courtId = (int) $request->query('court_id', 1);
        $rawDates = (string) $request->query('dates', '');
        $dates = array_values(array_filter(array_map('trim', explode(',', $rawDates))));
        if (empty($dates)) {
            $dates = [date('Y-m-d')];
        }

        return response()->json([
            'success' => true,
            'data' => $this->engine->getDaysSlotSummary($courtId, $dates),
        ]);
    }
}
