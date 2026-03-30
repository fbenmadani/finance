<?php

namespace App\Actions\Finance;

use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use App\Services\Finance\BankProviderFactory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SyncTransactionsAction
{
    public function __construct(
        protected BankProviderFactory $factory
    ) {}

    /**
     * @return Collection<int, Transaction>
     */
    public function execute(Account $account): Collection
    {
        $adapter = $this->factory->make($account->provider);

        $since = $account->transactions()->latest('date')->value('date');

        $providerTransactions = $adapter->getTransactions($account, $since);

        $syncedTransactions = collect();

        foreach ($providerTransactions as $transactionData) {
            // Check for deduplication
            $exists = Transaction::where('account_id', $account->id)
                ->where('provider_reference', $transactionData['provider_reference'])
                ->exists();

            if (! $exists) {
                DB::transaction(function () use ($account, $transactionData, &$syncedTransactions) {
                    $transaction = Transaction::create(array_merge($transactionData, [
                        'user_id' => $account->user_id,
                        'account_id' => $account->id,
                    ]));

                    $account->balance += $transactionData['amount'];
                    $account->save();

                    $syncedTransactions->push($transaction);
                });
            }
        }

        return $syncedTransactions;
    }
}
