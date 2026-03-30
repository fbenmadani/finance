<?php

namespace App\Services\Finance;

use App\Contracts\Finance\BankProviderInterface;
use App\Models\Finance\Account;

class ManualImportAdapter implements BankProviderInterface
{
    public function getAccounts(): array
    {
        return [];
    }

    public function getTransactions(Account $account, ?\DateTimeInterface $since = null): array
    {
        return [];
    }
}
