<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'class_code' => $this->class_code,
            'class_name' => $this->class_name,
            'description' => $this->description,
            'teacher_id' => $this->teacher_id,
            'sessions_count' => $this->when(isset($this->sessions_count), $this->sessions_count),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}


