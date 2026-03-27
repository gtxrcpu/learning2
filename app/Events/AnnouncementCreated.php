<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AnnouncementCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $title;
    public $message;
    public $targetUsers;
    public $createdBy;

    /**
     * Create a new event instance.
     *
     * @param string $title
     * @param string $message
     * @param array|null $targetUsers Array of user IDs, or null for all students
     * @param string $createdBy
     */
    public function __construct(string $title, string $message, ?array $targetUsers = null, string $createdBy = 'System')
    {
        $this->title = $title;
        $this->message = $message;
        $this->targetUsers = $targetUsers;
        $this->createdBy = $createdBy;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [];

        if ($this->targetUsers === null) {
            // Broadcast to all students channel
            $channels[] = new Channel('announcements');
        } else {
            // Broadcast to specific students
            foreach ($this->targetUsers as $userId) {
                $channels[] = new PrivateChannel('student.' . $userId);
            }
        }

        // Always broadcast to admin dashboard
        $channels[] = new PrivateChannel('admin.dashboard');

        return $channels;
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'announcement.created';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'created_by' => $this->createdBy,
            'timestamp' => now()->toISOString(),
        ];
    }
}
