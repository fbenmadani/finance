<?php

use App\Models\Finance\Budget;
use App\Models\Finance\Category;
use App\Models\User;

it('can create a budget', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['user_id' => $user->id]);

    $budget = Budget::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'amount' => 500.00,
        'period' => 'monthly',
        'warn_at' => 75,
    ]);

    expect($budget->amount)->toBe('500.00')
        ->and($budget->period)->toBe('monthly')
        ->and($budget->warn_at)->toBe(75)
        ->and($budget->user->id)->toBe($user->id)
        ->and($budget->category->id)->toBe($category->id);
});

it('belongs to a user and category', function () {
    $budget = Budget::factory()->create();

    expect($budget->user)->toBeInstanceOf(User::class)
        ->and($budget->category)->toBeInstanceOf(Category::class);
});
