<?php

use App\Actions\Finance\SyncTransactionsAction;
use App\Contracts\Finance\BankProviderInterface;
use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use App\Services\Finance\BankProviderFactory;
use Mockery\MockInterface;

it('syncs transactions from provider and updates account balance', function () {
    $account = Account::factory()->create(['balance' => 1000]);

    $mockTransactions = [
        [
            'amount' => -50.00,
            'description' => 'Netflix',
            'date' => now()->toDateString(),
            'is_pending' => false,
            'provider_reference' => 'ref_1',
        ],
        [
            'amount' => 1500.00,
            'description' => 'Salary',
            'date' => now()->toDateString(),
            'is_pending' => false,
            'provider_reference' => 'ref_2',
        ],
    ];

    $mockAdapter = Mockery::mock(BankProviderInterface::class, function (MockInterface $mock) use ($account, $mockTransactions) {
        $mock->shouldReceive('getTransactions')
            ->once()
            ->with(Mockery::on(fn ($arg) => $arg->id === $account->id), Mockery::any())
            ->andReturn($mockTransactions);
    });

    $mockFactory = Mockery::mock(BankProviderFactory::class, function (MockInterface $mock) use ($mockAdapter) {
        $mock->shouldReceive('make')
            ->once()
            ->andReturn($mockAdapter);
    });

    $action = new SyncTransactionsAction($mockFactory);
    $synced = $action->execute($account);

    expect($synced)->toHaveCount(2)
        ->and($account->fresh()->balance)->toBe('2450.00')
        ->and(Transaction::count())->toBe(2);
});

it('prevents duplicate transactions by provider_reference', function () {
    $account = Account::factory()->create(['balance' => 1000]);

    Transaction::factory()->create([
        'account_id' => $account->id,
        'provider_reference' => 'ref_1',
    ]);

    $mockTransactions = [
        [
            'amount' => -50.00,
            'description' => 'Netflix',
            'date' => now()->toDateString(),
            'is_pending' => false,
            'provider_reference' => 'ref_1', // Duplicate
        ],
    ];

    $mockAdapter = Mockery::mock(BankProviderInterface::class, function (MockInterface $mock) use ($mockTransactions) {
        $mock->shouldReceive('getTransactions')->andReturn($mockTransactions);
    });

    $mockFactory = Mockery::mock(BankProviderFactory::class, function (MockInterface $mock) use ($mockAdapter) {
        $mock->shouldReceive('make')->andReturn($mockAdapter);
    });

    $action = new SyncTransactionsAction($mockFactory);
    $synced = $action->execute($account);

    expect($synced)->toHaveCount(0)
        ->and(Transaction::count())->toBe(1);
});
