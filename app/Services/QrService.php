<?php

namespace App\Services;

use Illuminate\Support\Str;

class QrService
{
    public function generateToken(): string
    {
        return Str::random(32);
    }

    public function generateQrData($request): array
    {
        return [
            'session_id' => null, // Will be filled after session creation
            'token' => $this->generateToken(),
            'expires_at' => $request->end_at ?? now()->addHours(2),
        ];
    }

    public function validate(int $sessionId, string $token): bool
    {
        $session = \App\Models\Session::find($sessionId);

        if (!$session || !$session->isActive()) {
            return false;
        }

        return isset($session->qr_code['token']) && $session->qr_code['token'] === $token;
    }
}
