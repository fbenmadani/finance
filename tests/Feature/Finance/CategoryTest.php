<?php

use App\Models\Finance\Category;
use App\Models\User;

it('can create a category', function () {
    $user = User::factory()->create();

    $category = Category::factory()->create([
        'user_id' => $user->id,
        'name' => 'Groceries',
        'type' => 'expense',
    ]);

    expect($category->name)->toBe('Groceries')
        ->and($category->type)->toBe('expense')
        ->and($category->user->id)->toBe($user->id);
});

it('can have a parent and children', function () {
    $parent = Category::factory()->create(['name' => 'Food']);
    $child = Category::factory()->create([
        'name' => 'Groceries',
        'parent_id' => $parent->id,
    ]);

    expect($child->parent->id)->toBe($parent->id)
        ->and($parent->children)->toHaveCount(1)
        ->and($parent->children->first()->id)->toBe($child->id);
});

it('can be a system default category', function () {
    $category = Category::factory()->create(['user_id' => null]);

    expect($category->user)->toBeNull();
});
