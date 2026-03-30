<?php

namespace App\Contracts\Finance;

use App\Models\Finance\Account;

interface BankProviderInterface
{
    /**
     * @return array<int, array{
     *     provider_id: string,
     *     name: string,
     *     type: string,
     *     balance: float,
     *     currency: string,
     * }>
     */
    public function getAccounts(): array;

    /**
     * @return array<int, array{
     *     amount: float,
     *     description: string,
     *     date: string,
     *     is_pending: bool,
     *     provider_reference: string,
     * }>
     */
    public function getTransactions(Account $account, ?\DateTimeInterface $since = null): array;
}
