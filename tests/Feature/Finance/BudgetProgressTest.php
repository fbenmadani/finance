<?php

use App\Models\Finance\Account;
use App\Models\Finance\Budget;
use App\Models\Finance\Category;
use App\Models\Finance\Transaction;
use App\Models\User;

it('calculates current spending correctly for a monthly budget', function () {
    $user = User::factory()->create();
    $account = Account::factory()->create(['user_id' => $user->id]);
    $category = Category::factory()->create(['user_id' => $user->id]);

    $budget = Budget::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'amount' => 1000,
        'period' => 'monthly',
    ]);

    // Transaction in current month
    Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => -200,
        'date' => now()->toDateString(),
    ]);

    // Transaction in another category
    Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => Category::factory()->create()->id,
        'amount' => -100,
        'date' => now()->toDateString(),
    ]);

    // Transaction in another month
    Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => -50,
        'date' => now()->subMonthNoOverflow()->toDateString(),
    ]);

    // Income transaction (should be ignored)
    Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => 500,
        'date' => now()->toDateString(),
    ]);

    expect($budget->getCurrentSpending())->toBe(200.0)
        ->and($budget->getProgressPercentage())->toBe(20);
});
