<?php

namespace App\Events;

use App\Models\StudentAttendance;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceMarked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $attendance;

    /**
     * Create a new event instance.
     */
    public function __construct(StudentAttendance $attendance)
    {
        $this->attendance = $attendance->load(['student', 'markedBy']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('student.' . $this->attendance->user_id),
            new PrivateChannel('admin.dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'attendance.marked';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->attendance->id,
            'student_id' => $this->attendance->user_id,
            'student_name' => $this->attendance->student->name,
            'date' => $this->attendance->date->toDateString(),
            'status' => $this->attendance->status,
            'status_label' => $this->attendance->status_label,
            'status_color' => $this->attendance->status_color,
            'notes' => $this->attendance->notes,
            'marked_by' => $this->attendance->markedBy?->name,
            'created_at' => $this->attendance->created_at->toISOString(),
        ];
    }
}
