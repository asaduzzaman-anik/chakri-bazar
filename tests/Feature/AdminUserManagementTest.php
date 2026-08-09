<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an admin list users and update a role', function () {
    $admin = User::factory()->admin()->create();
    $applicant = User::factory()->applicant()->create([
        'name' => 'Role Change Target',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertSuccessful()
        ->assertSee('Role Change Target');

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $applicant), [
            'role' => Role::Employer->value,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($applicant->fresh()->role)->toBe(Role::Employer->value);
});

it('prevents an admin from changing their own role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('admin.users.index'))
        ->patch(route('admin.users.role', $admin), [
            'role' => Role::Applicant->value,
        ])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error');

    expect($admin->fresh()->role)->toBe(Role::Admin->value);
});

it('lets an admin delete another user', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->applicant()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(User::query()->whereKey($user->id)->exists())->toBeFalse();
});
