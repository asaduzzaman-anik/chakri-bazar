<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registers an applicant and redirects to the applicant dashboard', function () {
    $this->post(route('register'), [
        'role' => Role::Applicant->value,
        'name' => 'New Applicant',
        'email' => 'new-applicant@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])
        ->assertRedirect(route('applicant.dashboard'));

    $this->assertAuthenticated();

    expect(User::query()->where('email', 'new-applicant@example.com')->first())
        ->role->toBe(Role::Applicant->value)
        ->email_verified_at->toBeNull();
});

it('registers an employer and sends them to company profile setup', function () {
    $this->post(route('register'), [
        'role' => Role::Employer->value,
        'name' => 'New Employer',
        'email' => 'new-employer@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])
        ->assertRedirect(route('employer.company-profile.edit'))
        ->assertSessionHas('success');

    $this->assertAuthenticated();
});

it('logs in a user and redirects by role', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin-login@example.com',
        'password' => 'password123',
    ]);

    $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'password123',
    ])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

it('rejects invalid login credentials', function () {
    User::factory()->create([
        'email' => 'login-fail@example.com',
        'password' => 'password123',
    ]);

    $this->from(route('login'))
        ->post(route('login'), [
            'email' => 'login-fail@example.com',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
