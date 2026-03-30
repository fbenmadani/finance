<?php

namespace App\Observers\Finance;

use App\Models\Finance\Budget;
use App\Models\Finance\Transaction;
use App\Notifications\Finance\BudgetThresholdReached;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        // If it's an expense, check associated budgets
        if ($transaction->amount < 0) {
            $budget = Budget::where('user_id', $transaction->user_id)
                ->where('category_id', $transaction->category_id)
                ->first();

            if ($budget) {
                $progress = $budget->getProgressPercentage();

                if ($progress >= $budget->warn_at) {
                    $transaction->user->notify(new BudgetThresholdReached($budget, $progress));
                }
            }
        }
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }
}
