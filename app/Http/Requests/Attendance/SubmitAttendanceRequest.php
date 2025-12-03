<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_id' => 'required|exists:class_sessions,id',
            'qr_token' => 'sometimes|string',
            'location_lat' => 'nullable|numeric|between:-90,90',
            'location_lng' => 'nullable|numeric|between:-180,180',
            'wifi_ssid' => 'nullable|string',
            'source' => 'sometimes|string|in:qr,manual',
            'metadata' => 'nullable|array',
        ];
    }
}
