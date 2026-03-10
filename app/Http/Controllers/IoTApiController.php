<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class IoTApiController extends Controller
{
    /**
     * POST /api/scan
     * Called by ESP32-CAM when a QR code is scanned.
     */
    public function scan(Request $request): JsonResponse
    {
        // Simple API key check (set in .env as IOT_API_KEY)
        $apiKey = $request->header('X-API-Key');
        if (config('app.iot_api_key') && $apiKey !== config('app.iot_api_key')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'student_id' => 'required|string',
        ]);

        $student = Student::where('student_id', $request->student_id)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
            ], 404);
        }

        // Auto-detect IN/OUT based on last log
        $lastLog = Log::where('student_id', $student->student_id)->latest()->first();
        $type = $request->type ?? ($lastLog && $lastLog->type === 'IN' ? 'OUT' : 'IN');

        $log = Log::create([
            'student_id'   => $student->student_id,
            'student_name' => $student->name,
            'course'       => $student->course,
            'year'         => $student->year,
            'type'         => $type,
            'device_id'    => $request->device_id ?? 'ESP32',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log recorded successfully',
            'data'    => [
                'student_id'  => $student->student_id,
                'name'        => $student->name,
                'course'      => $student->course,
                'year'        => $student->year,
                'type'        => $type,
                'timestamp'   => $log->created_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * GET /api/student/{student_id}
     * Get student info and current status.
     */
    public function student(Request $request, string $studentId): JsonResponse
    {
        $apiKey = $request->header('X-API-Key');
        if (config('app.iot_api_key') && $apiKey !== config('app.iot_api_key')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $student = Student::where('student_id', $studentId)->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        $lastLog = Log::where('student_id', $student->student_id)->latest()->first();

        return response()->json([
            'success' => true,
            'student' => [
                'id'               => $student->id,
                'student_id'       => $student->student_id,
                'name'             => $student->name,
                'course'           => $student->course,
                'year'             => $student->year,
                'last_log'         => $lastLog?->type,
                'currently_inside' => $lastLog && $lastLog->type === 'IN',
            ],
        ]);
    }

    /**
     * GET /api/status
     * System health check.
     */
    public function status(): JsonResponse
    {
        return response()->json([
            'status'    => 'online',
            'students'  => Student::count(),
            'logs_today' => Log::whereDate('created_at', today())->count(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
