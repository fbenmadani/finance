<?php

use App\Models\Finance\Account;
use App\Models\Finance\Budget;
use App\Models\Finance\Category;
use App\Models\Finance\Transaction;
use App\Models\User;
use App\Notifications\Finance\BudgetThresholdReached;
use Illuminate\Support\Facades\Notification;

it('sends a notification when budget threshold is reached', function () {
    Notification::fake();

    $user = User::factory()->create();
    $account = Account::factory()->create(['user_id' => $user->id]);
    $category = Category::factory()->create(['user_id' => $user->id]);

    $budget = Budget::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'amount' => 100,
        'warn_at' => 80,
    ]);

    // Transaction that hits 85%
    Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => -85,
        'date' => now()->toDateString(),
    ]);

    Notification::assertSentTo(
        $user,
        BudgetThresholdReached::class,
        fn ($notification) => $notification->budget->id === $budget->id && $notification->percentage === 85
    );
});
