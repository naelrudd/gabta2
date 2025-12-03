<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Session\StoreSessionRequest;
use App\Http\Requests\Session\UpdateSessionRequest;
use App\Http\Resources\SessionResource;
use App\Models\Session;
use App\Services\QrService;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct(
        private QrService $qrService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/sessions",
     *     tags={"Sessions"},
     *     summary="List all sessions",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         description="Filter by date (YYYY-MM-DD)",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(
     *         name="course_code",
     *         in="query",
     *         description="Filter by course code",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Sessions retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Session")),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Session::with('creator');

        if ($request->has('date')) {
            $query->whereDate('start_at', $request->date);
        }

        if ($request->has('course_code')) {
            $query->where('course_code', $request->course_code);
        }

        $sessions = $query->orderBy('start_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => SessionResource::collection($sessions),
            'meta' => [
                'current_page' => $sessions->currentPage(),
                'total' => $sessions->total(),
                'per_page' => $sessions->perPage(),
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/sessions",
     *     tags={"Sessions"},
     *     summary="Create a new session (Staff/Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","course_code","location","start_at","end_at"},
     *             @OA\Property(property="title", type="string", example="Web Programming Class"),
     *             @OA\Property(property="description", type="string", example="Introduction to Laravel"),
     *             @OA\Property(property="course_code", type="string", example="CS401"),
     *             @OA\Property(property="location", type="string", example="Room A301"),
     *             @OA\Property(property="start_at", type="string", format="date-time"),
     *             @OA\Property(property="end_at", type="string", format="date-time")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Session created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Session")
     *         )
     *     ),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function store(StoreSessionRequest $request)
    {
        $data = $request->validated();

        // Set default QR mode if not provided
        $data['qr_mode'] = $data['qr_mode'] ?? 'static';
        $data['qr_token'] = $this->qrService->generateToken();
        $data['qr_refresh_interval'] = $data['qr_refresh_interval'] ?? 60;
        $data['created_by'] = $request->user()->id;

        $session = Session::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Session created successfully',
            'data' => new SessionResource($session),
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/sessions/{id}",
     *     tags={"Sessions"},
     *     summary="Get session details",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Session details",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Session")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Session not found")
     * )
     */
    public function show(Session $session)
    {
        return response()->json([
            'success' => true,
            'data' => new SessionResource($session->load('creator', 'attendances.user')),
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/sessions/{id}",
     *     tags={"Sessions"},
     *     summary="Update a session (Staff/Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="course_code", type="string"),
     *             @OA\Property(property="location", type="string"),
     *             @OA\Property(property="start_at", type="string", format="date-time"),
     *             @OA\Property(property="end_at", type="string", format="date-time")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Session updated",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Session")
     *         )
     *     )
     * )
     */
    public function update(UpdateSessionRequest $request, Session $session)
    {
        $session->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Session updated successfully',
            'data' => new SessionResource($session),
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/sessions/{id}",
     *     tags={"Sessions"},
     *     summary="Delete a session (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Session deleted",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string")
     *         )
     *     ),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(Session $session)
    {
        $session->delete();

        return response()->json([
            'success' => true,
            'message' => 'Session deleted successfully',
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/sessions/{id}/qr-settings",
     *     tags={"Sessions"},
     *     summary="Update QR settings for a session (Teacher/Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="qr_mode", type="string", enum={"static","dynamic","location","wifi","combined"}),
     *             @OA\Property(property="qr_refresh_interval", type="integer", example=60),
     *             @OA\Property(property="location_lat", type="number", format="float"),
     *             @OA\Property(property="location_lng", type="number", format="float"),
     *             @OA\Property(property="location_radius", type="integer", example=50),
     *             @OA\Property(property="allowed_wifi_ssids", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="QR settings updated",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Session")
     *         )
     *     )
     * )
     */
    public function updateQrSettings(Request $request, Session $session)
    {
        $validated = $request->validate([
            'qr_mode' => 'required|in:static,dynamic,location,wifi,combined',
            'qr_refresh_interval' => 'nullable|integer|min:30|max:300',
            'location_lat' => 'nullable|numeric|between:-90,90',
            'location_lng' => 'nullable|numeric|between:-180,180',
            'location_radius' => 'nullable|integer|min:10|max:1000',
            'allowed_wifi_ssids' => 'nullable|array',
            'allowed_wifi_ssids.*' => 'string',
        ]);

        // Generate new token if mode changes
        if ($validated['qr_mode'] !== $session->qr_mode || !$session->qr_token) {
            $validated['qr_token'] = $this->qrService->generateToken();
        }

        $session->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'QR settings updated successfully',
            'data' => new SessionResource($session),
        ]);
    }
}
