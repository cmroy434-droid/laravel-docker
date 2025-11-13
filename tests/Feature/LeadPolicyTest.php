<?php

use App\Models\Lead;
use App\Models\User;

it('allows assignee to update lead', function () {
    $user = User::factory()->create(['role' => 'sales_rep']);
    $lead = Lead::factory()->create(['assigned_to' => $user->id]);
    $this->actingAs($user);
    $resp = $this->put(route('leads.update', $lead), [
        'client_id' => $lead->client_id,
        'assigned_to' => $user->id,
        'stage' => 'contacted',
        'notes' => 'updated',
    ]);
    $resp->assertRedirect(route('leads.index'));
    expect($lead->refresh()->stage)->toBe('contacted');
});
