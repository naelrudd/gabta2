<?php

namespace App\Http\Controllers\Api;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *     @OA\Property(property="role", type="string", enum={"admin","staff","student"}, example="student"),
 *     @OA\Property(property="phone", type="string", nullable=true, example="+628123456789"),
 *     @OA\Property(property="avatar", type="string", nullable=true, example="avatars/user.jpg"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Session",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Web Programming Class"),
 *     @OA\Property(property="description", type="string", nullable=true, example="Introduction to Laravel"),
 *     @OA\Property(property="course_code", type="string", example="CS401"),
 *     @OA\Property(property="location", type="string", example="Room A301"),
 *     @OA\Property(property="start_at", type="string", format="date-time"),
 *     @OA\Property(property="end_at", type="string", format="date-time"),
 *     @OA\Property(property="qr_code", type="object",
 *         @OA\Property(property="token", type="string", example="abc123xyz"),
 *         @OA\Property(property="expires_at", type="string", format="date-time")
 *     ),
 *     @OA\Property(property="created_by", type="integer", example=2),
 *     @OA\Property(property="creator", ref="#/components/schemas/User"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 *
 * @OA\Schema(
 *     schema="Attendance",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="session_id", type="integer", example=1),
 *     @OA\Property(property="user_id", type="integer", example=3),
 *     @OA\Property(property="status", type="string", enum={"present","late","absent"}, example="present"),
 *     @OA\Property(property="checkin_at", type="string", format="date-time"),
 *     @OA\Property(property="source", type="string", enum={"qr","manual"}, example="qr"),
 *     @OA\Property(property="location_lat", type="number", format="float", nullable=true, example=-6.2088),
 *     @OA\Property(property="location_lng", type="number", format="float", nullable=true, example=106.8456),
 *     @OA\Property(property="metadata", type="object", nullable=true),
 *     @OA\Property(property="user", ref="#/components/schemas/User"),
 *     @OA\Property(property="session", ref="#/components/schemas/Session"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Schemas
{
    // This class is only for Swagger schema definitions
}
