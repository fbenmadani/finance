<?php

use App\Models\Finance\Account;
use App\Models\User;

it('can create an account', function () {
    $user = User::factory()->create();

    $account = Account::factory()->create([
        'user_id' => $user->id,
        'name' => 'Main Checking',
        'type' => 'checking',
        'balance' => 1000.50,
        'currency' => 'USD',
    ]);

    expect($account->name)->toBe('Main Checking')
        ->and($account->type)->toBe('checking')
        ->and($account->balance)->toBe('1000.50')
        ->and($account->user->id)->toBe($user->id);
});

it('belongs to a user', function () {
    $account = Account::factory()->create();

    expect($account->user)->toBeInstanceOf(User::class);
});
