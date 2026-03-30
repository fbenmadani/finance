<?php

namespace App\Services\Finance;

use App\Contracts\Finance\BankProviderInterface;
use InvalidArgumentException;

class BankProviderFactory
{
    public function make(?string $provider = null): BankProviderInterface
    {
        if ($provider === null || $provider === 'manual') {
            return new ManualImportAdapter;
        }

        // Add other providers here (e.g., 'plaid')

        throw new InvalidArgumentException("Unknown bank provider: {$provider}");
    }
}
