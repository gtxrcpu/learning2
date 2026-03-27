<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GradeResource extends JsonResource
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
            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
            ],
            'tugas' => [
                'id' => $this->tugas->id,
                'judul' => $this->tugas->judul,
            ],
            'grade' => (float) $this->grade,
            'max_grade' => (float) $this->max_grade,
            'percentage' => (float) $this->percentage,
            'letter_grade' => $this->letter_grade,
            'formatted_grade' => $this->formatted_grade,
            'feedback' => $this->feedback,
            'graded_by' => [
                'id' => $this->gradedBy?->id,
                'name' => $this->gradedBy?->name,
            ],
            'graded_at' => $this->graded_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
