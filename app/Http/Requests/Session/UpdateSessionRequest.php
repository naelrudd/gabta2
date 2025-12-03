<?php

namespace App\Http\Requests\Session;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->canManageSessions();
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'course_code' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'start_at' => 'sometimes|date',
            'end_at' => 'sometimes|date|after:start_at',

            // QR Settings
            'qr_mode' => 'sometimes|in:static,dynamic,location,wifi,combined',
            'qr_refresh_interval' => 'nullable|integer|min:30|max:300',
            'location_lat' => 'nullable|numeric|between:-90,90',
            'location_lng' => 'nullable|numeric|between:-180,180',
            'location_radius' => 'nullable|integer|min:10|max:1000',
            'allowed_wifi_ssids' => 'nullable|array',
            'allowed_wifi_ssids.*' => 'string',
        ];
    }
}
