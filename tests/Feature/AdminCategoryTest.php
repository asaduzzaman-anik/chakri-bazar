<?php

use App\Models\Category;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an admin create update and delete a category', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Data Science',
        ])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    $category = Category::query()->where('name', 'Data Science')->first();

    expect($category)->not->toBeNull()
        ->and($category->slug)->toBe('data-science');

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'AI & Data Science',
        ])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    expect($category->fresh()->name)->toBe('AI & Data Science');

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Category::query()->whereKey($category->id)->exists())->toBeFalse();
});

it('blocks deleting a category that still has jobs', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    JobList::factory()->for($category)->create();

    $this->actingAs($admin)
        ->from(route('admin.categories.index'))
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    expect(Category::query()->whereKey($category->id)->exists())->toBeTrue();
});
