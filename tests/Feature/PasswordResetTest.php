<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('shows the forgot password form', function () {
    $this->get(route('password.request'))
        ->assertSuccessful()
        ->assertSee('Forgot password');
});

it('sends a password reset link for a known email', function () {
    Notification::fake();

    $user = User::factory()->create([
        'role' => Role::Applicant->value,
    ]);

    $this->post(route('password.email'), [
        'email' => $user->email,
    ])
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo($user, ResetPassword::class);
});

it('does not reveal whether an unknown email exists', function () {
    Notification::fake();

    $this->post(route('password.email'), [
        'email' => 'missing@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('email');

    Notification::assertNothingSent();
});

it('resets the password with a valid token and allows login', function () {
    Notification::fake();

    $user = User::factory()->create([
        'role' => Role::Applicant->value,
        'password' => 'old-password',
    ]);

    $this->post(route('password.email'), [
        'email' => $user->email,
    ]);

    $token = null;

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
        $token = $notification->token;

        return true;
    });

    $this->get(route('password.reset', [
        'token' => $token,
        'email' => $user->email,
    ]))
        ->assertSuccessful()
        ->assertSee('Reset password');

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('success');

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'new-password',
    ])->assertRedirect(route('applicant.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('requires password confirmation when resetting', function () {
    Notification::fake();

    $user = User::factory()->create([
        'role' => Role::Applicant->value,
        'password' => 'old-password',
    ]);

    $this->post(route('password.email'), [
        'email' => $user->email,
    ]);

    $token = null;

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
        $token = $notification->token;

        return true;
    });

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'different-password',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('password');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});

it('rejects an invalid reset token', function () {
    $user = User::factory()->create([
        'role' => Role::Applicant->value,
    ]);

    $this->post(route('password.store'), [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])
        ->assertRedirect()
        ->assertSessionHasErrors('email');
});
