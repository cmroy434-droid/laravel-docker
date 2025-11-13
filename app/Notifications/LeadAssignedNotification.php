<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeadAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    public function via($notifiable): array { return ['mail','database']; }

    public function toMail($notifiable): MailMessage {
        return (new MailMessage)
            ->subject('New Lead Assigned')
            ->line("Lead for client {$this->lead->client->name} assigned to you.")
            ->action('View Leads', url('/leads'));
    }

    public function toArray($notifiable): array {
        return ['lead_id' => $this->lead->id, 'stage' => $this->lead->stage];
    }
}
