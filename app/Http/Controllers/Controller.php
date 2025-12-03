<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="GABTA API Documentation",
 *     version="1.0.0",
 *     description="API documentation for GABTA (Attendance Management System)",
 *     @OA\Contact(
 *         email="admin@gabta.app"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
abstract class Controller
{
    //
}
