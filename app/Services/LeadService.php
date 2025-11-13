<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\User;
use App\Notifications\LeadAssignedNotification;
use Illuminate\Support\Facades\Notification;

class LeadService
{
    public function create(array $data): Lead
    {
        $lead = Lead::create($data);
        if ($assignee = User::find($lead->assigned_to)) {
            Notification::send($assignee, new LeadAssignedNotification($lead));
        }
        return $lead;
    }
}
