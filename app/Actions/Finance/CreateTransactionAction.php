<?php

namespace App\Actions\Finance;

use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use Illuminate\Support\Facades\DB;

class CreateTransactionAction
{
    /**
     * @param array{
     *     user_id: int,
     *     account_id: int,
     *     category_id: int|null,
     *     amount: float|string,
     *     description: string,
     *     date: string,
     *     is_pending: bool|null,
     *     provider_reference: string|null,
     * } $data
     */
    public function execute(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create($data);

            $account = Account::findOrFail($data['account_id']);
            $account->balance += $data['amount'];
            $account->save();

            return $transaction;
        });
    }
}
