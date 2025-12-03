<?php

namespace App\Http\Requests\Session;

use Illuminate\Foundation\Http\FormRequest;

class StoreSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->canManageSessions();
    }

    public function rules(): array
    {
        return [
            'class_id' => 'nullable|exists:classes,id',
            'session_name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'course_code' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after:start_at',
            'no_time_limit' => 'nullable|boolean',

            // QR Settings
            'qr_mode' => 'nullable|in:static,dynamic,location,wifi,combined',
            'qr_refresh_interval' => 'nullable|integer|min:30|max:300',
            'location_lat' => 'nullable|numeric|between:-90,90',
            'location_lng' => 'nullable|numeric|between:-180,180',
            'location_radius' => 'nullable|integer|min:10|max:1000',
            'allowed_wifi_ssids' => 'nullable|array',
            'allowed_wifi_ssids.*' => 'string',
        ];
    }
}
