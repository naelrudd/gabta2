<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\SubmitAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Session;
use App\Services\AttendanceService;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService
    ) {}

    /**
     * @OA\Post(
     *     path="/api/attendance/submit",
     *     tags={"Attendance"},
     *     summary="Submit attendance for a session",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"session_id","qr_token"},
     *             @OA\Property(property="session_id", type="integer", example=1),
     *             @OA\Property(property="qr_token", type="string", example="abc123xyz"),
     *             @OA\Property(property="source", type="string", enum={"qr","manual"}, example="qr"),
     *             @OA\Property(property="location_lat", type="number", format="float", example=-6.2088),
     *             @OA\Property(property="location_lng", type="number", format="float", example=106.8456),
     *             @OA\Property(property="metadata", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Attendance recorded",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Attendance")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function submit(SubmitAttendanceRequest $request)
    {
        $attendance = $this->attendanceService->submit(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance recorded successfully',
            'data' => new AttendanceResource($attendance),
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/attendance/session/{id}",
     *     tags={"Attendance"},
     *     summary="Get all attendances for a session (Staff/Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Session attendances",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Attendance"))
     *         )
     *     )
     * )
     */
    public function bySession(Session $session)
    {
        $attendances = $session->attendances()->with('user')->get();

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($attendances),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/attendance/user/{userId}",
     *     tags={"Attendance"},
     *     summary="Get attendance history for a user",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User attendance history",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Attendance"))
     *         )
     *     )
     * )
     */
    public function byUser($userId)
    {
        $attendances = Attendance::where('user_id', $userId)
            ->with('session')
            ->orderBy('checkin_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($attendances),
        ]);
    }
}
