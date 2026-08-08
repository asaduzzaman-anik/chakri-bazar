<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('allows an authenticated user to change their password and stay logged in', function (string $role) {
    $user = User::factory()->create([
        'role' => $role,
        'password' => 'old-password',
    ]);

    $this->actingAs($user)
        ->get(route('password.edit'))
        ->assertSuccessful()
        ->assertSee('Change your password');

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertAuthenticatedAs($user);
    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
})->with([
    'applicant' => [Role::Applicant->value],
    'employer' => [Role::Employer->value],
    'admin' => [Role::Admin->value],
]);

it('requires the current password', function () {
    $user = User::factory()->create([
        'role' => Role::Applicant->value,
        'password' => 'old-password',
    ]);

    $this->actingAs($user)
        ->from(route('password.edit'))
        ->put(route('password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect(route('password.edit'))
        ->assertSessionHasErrors('current_password');

    $this->assertAuthenticatedAs($user);
    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});

it('requires password confirmation when changing password', function () {
    $user = User::factory()->create([
        'role' => Role::Applicant->value,
        'password' => 'old-password',
    ]);

    $this->actingAs($user)
        ->from(route('password.edit'))
        ->put(route('password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'different-password',
        ])
        ->assertRedirect(route('password.edit'))
        ->assertSessionHasErrors('password');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});

it('requires guests to log in before changing password', function () {
    $this->get(route('password.edit'))->assertRedirect(route('login'));
    $this->put(route('password.update'))->assertRedirect(route('login'));
});
