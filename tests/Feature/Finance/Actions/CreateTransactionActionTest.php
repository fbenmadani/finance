<?php

use App\Actions\Finance\CreateTransactionAction;
use App\Models\Finance\Account;
use App\Models\Finance\Category;
use App\Models\User;

it('creates a transaction and updates account balance', function () {
    $user = User::factory()->create();
    $account = Account::factory()->create([
        'user_id' => $user->id,
        'balance' => 1000.00,
    ]);
    $category = Category::factory()->create(['user_id' => $user->id]);

    $data = [
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => -100.50,
        'description' => 'Groceries',
        'date' => now()->toDateString(),
    ];

    $action = new CreateTransactionAction;
    $transaction = $action->execute($data);

    expect($transaction->amount)->toBe('-100.50')
        ->and($account->fresh()->balance)->toBe('899.50');
});

it('correctly handles positive transactions (income)', function () {
    $user = User::factory()->create();
    $account = Account::factory()->create([
        'user_id' => $user->id,
        'balance' => 1000.00,
    ]);

    $data = [
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => null,
        'amount' => 500.00,
        'description' => 'Salary',
        'date' => now()->toDateString(),
    ];

    $action = new CreateTransactionAction;
    $action->execute($data);

    expect($account->fresh()->balance)->toBe('1500.00');
});
