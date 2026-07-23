<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

it('allows a normal login attempt', function () {
    $user = User::factory()->create([
        'role' => Role::Applicant->value,
        'password' => 'password',
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('applicant.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('returns too many requests after exceeding the login rate limit', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('login.store'), [
            'email' => 'attacker@example.com',
            'password' => 'wrong-password',
        ]);
    }

    $this->post(route('login.store'), [
        'email' => 'attacker@example.com',
        'password' => 'wrong-password',
    ])->assertTooManyRequests();
});
