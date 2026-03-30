<?php

use App\Models\Finance\Account;
use App\Models\Finance\Category;
use App\Models\Finance\Transaction;
use App\Models\User;

it('can create a transaction', function () {
    $user = User::factory()->create();
    $account = Account::factory()->create(['user_id' => $user->id]);
    $category = Category::factory()->create(['user_id' => $user->id]);

    $transaction = Transaction::factory()->create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'category_id' => $category->id,
        'amount' => -50.25,
        'description' => 'Groceries',
        'date' => now()->toDateString(),
    ]);

    expect($transaction->amount)->toBe('-50.25')
        ->and($transaction->description)->toBe('Groceries')
        ->and($transaction->account->id)->toBe($account->id)
        ->and($transaction->category->id)->toBe($category->id);
});

it('belongs to a user, account and category', function () {
    $transaction = Transaction::factory()->create();

    expect($transaction->user)->toBeInstanceOf(User::class)
        ->and($transaction->account)->toBeInstanceOf(Account::class)
        ->and($transaction->category)->toBeInstanceOf(Category::class);
});
