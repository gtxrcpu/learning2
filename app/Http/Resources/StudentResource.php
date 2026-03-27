<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'institusi' => [
                'id' => $this->institusi?->id,
                'nama' => $this->institusi?->nama,
            ],
            'last_login' => $this->last_login?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),

            // Conditional relationships
            'grades' => GradeResource::collection($this->whenLoaded('grades')),
            'attendance' => AttendanceResource::collection($this->whenLoaded('attendance')),

            // Statistics (when loaded)
            'stats' => $this->when(isset($this->stats), function () {
                return $this->stats;
            }),
        ];
    }
}
