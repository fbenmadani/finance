<?php

use App\Models\Finance\SavingGoal;
use App\Models\User;

it('can create a saving goal', function () {
    $user = User::factory()->create();

    $goal = SavingGoal::factory()->create([
        'user_id' => $user->id,
        'name' => 'New Car',
        'target_amount' => 20000.00,
        'current_amount' => 5000.00,
    ]);

    expect($goal->name)->toBe('New Car')
        ->and($goal->target_amount)->toBe('20000.00')
        ->and($goal->current_amount)->toBe('5000.00')
        ->and($goal->user->id)->toBe($user->id);
});

it('calculates progress percentage', function () {
    $goal = SavingGoal::factory()->make([
        'target_amount' => 1000,
        'current_amount' => 250,
    ]);

    expect($goal->progress_percentage)->toBe(25);
});

it('handles zero target amount for progress', function () {
    $goal = SavingGoal::factory()->make([
        'target_amount' => 0,
        'current_amount' => 250,
    ]);

    expect($goal->progress_percentage)->toBe(0);
});
