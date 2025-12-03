<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailVerification;
use App\Services\BrevoEmailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EmailVerificationController extends Controller
{
    public function __construct(
        private BrevoEmailService $emailService
    ) {}

    public function sendVerification(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Generate 64-character token
        $token = Str::random(64);
        $expiresAt = now()->addMinutes(60);

        // Save verification record
        EmailVerification::create([
            'email' => $request->email,
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        // Generate verification URL
        $verificationUrl = "https://gabta.my.id/verify-email?token={$token}";

        // Send email
        $sent = $this->emailService->sendVerificationEmail(
            $request->email,
            $request->name,
            $verificationUrl,
            60
        );

        if (!$sent) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send verification email. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Verification email sent successfully.',
        ]);
    }

    public function verifyEmail(string $token): JsonResponse
    {
        $verification = EmailVerification::where('token', $token)->first();

        if (!$verification) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification token.',
            ], 404);
        }

        if ($verification->isVerified()) {
            return response()->json([
                'success' => false,
                'message' => 'Email already verified.',
            ], 400);
        }

        if ($verification->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Verification token has expired. Please request a new one.',
            ], 400);
        }

        // Mark as verified
        $verification->update([
            'verified_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully.',
            'data' => [
                'email' => $verification->email,
                'verified_at' => $verification->verified_at,
            ],
        ]);
    }

    public function resendVerification(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Delete old verification records for this email
        EmailVerification::where('email', $request->email)->delete();

        // Call sendVerification
        return $this->sendVerification($request);
    }
}
