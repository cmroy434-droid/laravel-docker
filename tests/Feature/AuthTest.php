<?php

use App\Models\User;

it('logs in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'u@example.com', 'password' => bcrypt('Password@123')]);
    $resp = $this->post('/login', ['email' => 'u@example.com', 'password' => 'Password@123']);
    $resp->assertRedirect('/');
});
