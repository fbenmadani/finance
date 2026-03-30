<?php

namespace App\Models\Finance;

use App\Models\User;
use Database\Factories\Finance\BudgetFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    /** @use HasFactory<BudgetFactory> */
    use HasFactory;

    protected $table = 'finance_budgets';

    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'period',
        'warn_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'warn_at' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCurrentSpending(): float
    {
        $query = Transaction::where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('amount', '<', 0); // Only expenses

        if ($this->period === 'monthly') {
            $query->whereMonth('date', now()->month)
                ->whereYear('date', now()->year);
        } else {
            $query->whereYear('date', now()->year);
        }

        return abs($query->sum('amount'));
    }

    public function getProgressPercentage(): int
    {
        if ($this->amount <= 0) {
            return 0;
        }

        return (int) round(($this->getCurrentSpending() / $this->amount) * 100);
    }
}
