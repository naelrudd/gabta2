<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Session;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function __construct(
        private QrService $qrService
    ) {}

    public function submit(User $user, array $data): Attendance
    {
        $session = Session::findOrFail($data['session_id']);

        // Check if session is active
        if (!$session->isActive()) {
            throw ValidationException::withMessages([
                'session_id' => ['This session is not currently active.'],
            ]);
        }

        // Validate based on QR mode
        $this->validateQrMode($session, $data);

        // Check duplicate
        $existing = Attendance::where('session_id', $session->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'session_id' => ['You have already checked in to this session.'],
            ]);
        }

        // Determine status based on time
        $status = $this->determineStatus($session);

        return Attendance::create([
            'session_id' => $session->id,
            'user_id' => $user->id,
            'status' => $status,
            'checkin_at' => now(),
            'source' => $data['source'] ?? 'qr',
            'location_lat' => $data['location_lat'] ?? null,
            'location_lng' => $data['location_lng'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    private function validateQrMode(Session $session, array $data): void
    {
        $errors = [];

        // Validate QR token (static or dynamic)
        if ($session->requiresDynamicQr() || $session->isStaticQr()) {
            $validToken = $session->getCurrentQrToken();
            if (!isset($data['qr_token']) || $data['qr_token'] !== $validToken) {
                $errors['qr_token'] = ['Invalid or expired QR code.'];
            }
        }

        // Validate location
        if ($session->requiresLocationCheck()) {
            if (!isset($data['location_lat']) || !isset($data['location_lng'])) {
                $errors['location'] = ['Location is required for this session.'];
            } else {
                $distance = $this->calculateDistance(
                    $session->location_lat,
                    $session->location_lng,
                    $data['location_lat'],
                    $data['location_lng']
                );

                if ($distance > $session->location_radius) {
                    $errors['location'] = ["You must be within {$session->location_radius}m of the session location."];
                }
            }
        }

        // Validate WiFi
        if ($session->requiresWifiCheck()) {
            if (!isset($data['wifi_ssid'])) {
                $errors['wifi'] = ['WiFi connection is required for this session.'];
            } elseif (!in_array($data['wifi_ssid'], $session->allowed_wifi_ssids ?? [])) {
                $errors['wifi'] = ['You must be connected to an authorized WiFi network.'];
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2): float
    {
        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function determineStatus(Session $session): string
    {
        $now = now();
        $gracePeriod = 15; // minutes

        if ($now->lessThanOrEqualTo($session->start_at->addMinutes($gracePeriod))) {
            return 'present';
        }

        return 'late';
    }
}
