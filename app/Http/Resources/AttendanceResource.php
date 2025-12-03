<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'session' => new SessionResource($this->whenLoaded('session')),
            'user' => new UserResource($this->whenLoaded('user')),
            'status' => $this->status,
            'checkin_at' => $this->checkin_at,
            'source' => $this->source,
            'location_lat' => $this->location_lat,
            'location_lng' => $this->location_lng,
            'created_at' => $this->created_at,
        ];
    }
}
