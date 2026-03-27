<?php

namespace App\Events;

use App\Models\StudentGrade;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GradeUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $grade;

    /**
     * Create a new event instance.
     */
    public function __construct(StudentGrade $grade)
    {
        $this->grade = $grade->load(['student', 'tugas', 'gradedBy']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('student.' . $this->grade->user_id),
            new PrivateChannel('admin.dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'grade.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->grade->id,
            'student_id' => $this->grade->user_id,
            'student_name' => $this->grade->student->name,
            'tugas_id' => $this->grade->tugas_id,
            'tugas_title' => $this->grade->tugas->judul,
            'grade' => $this->grade->grade,
            'max_grade' => $this->grade->max_grade,
            'percentage' => $this->grade->percentage,
            'letter_grade' => $this->grade->letter_grade,
            'feedback' => $this->grade->feedback,
            'graded_by' => $this->grade->gradedBy?->name,
            'graded_at' => $this->grade->graded_at?->toISOString(),
            'created_at' => $this->grade->created_at->toISOString(),
        ];
    }
}
