<?php
use Livewire\Component;
use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use App\Models\Finance\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public function rendering($view): void
    {
        $user = Auth::user();
        
        $totalBalance = Account::where('user_id', $user->id)->sum('balance');
        
        $monthlyIncome = Transaction::where('user_id', $user->id)
            ->where('amount', '>', 0)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
            
        $monthlySpending = abs(Transaction::where('user_id', $user->id)
            ->where('amount', '<', 0)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount'));

        $spendingByCategory = Transaction::where('finance_transactions.user_id', $user->id)
            ->where('amount', '<', 0)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->join('finance_categories', 'finance_transactions.category_id', '=', 'finance_categories.id')
            ->select('finance_categories.name', DB::raw('abs(sum(amount)) as total'))
            ->groupBy('finance_categories.name')
            ->get();

        $view->with([
            'totalBalance' => $totalBalance,
            'monthlyIncome' => $monthlyIncome,
            'monthlySpending' => $monthlySpending,
            'spendingByCategory' => $spendingByCategory,
        ]);
    }
}
?>

<div class="space-y-6">
    <flux:heading size="xl">Finance Dashboard</flux:heading>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <flux:card class="space-y-2">
            <flux:text color="zinc" weight="medium">Total Balance</flux:text>
            <flux:heading size="xl">{{ Number::currency($totalBalance) }}</flux:heading>
        </flux:card>

        <flux:card class="space-y-2">
            <flux:text color="zinc" weight="medium">Monthly Income</flux:text>
            <flux:heading size="xl" color="green">{{ Number::currency($monthlyIncome) }}</flux:heading>
        </flux:card>

        <flux:card class="space-y-2">
            <flux:text color="zinc" weight="medium">Monthly Spending</flux:text>
            <flux:heading size="xl" color="red">{{ Number::currency($monthlySpending) }}</flux:heading>
        </flux:card>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <flux:card class="space-y-4">
            <flux:heading>Spending by Category</flux:heading>
            
            <div class="h-64 flex items-center justify-center">
                @if($spendingByCategory->isEmpty())
                    <flux:text color="zinc">No spending data for this month.</flux:text>
                @else
                    <canvas id="spendingChart"></canvas>
                @endif
            </div>
        </flux:card>

        <flux:card class="space-y-4">
            <flux:heading>Accounts</flux:heading>
            <div class="space-y-4">
                @foreach(App\Models\Finance\Account::where('user_id', auth()->id())->get() as $account)
                    <div class="flex justify-between items-center">
                        <div>
                            <flux:text weight="medium">{{ $account->name }}</flux:text>
                            <flux:text size="sm" color="zinc">{{ ucfirst($account->type) }}</flux:text>
                        </div>
                        <flux:text weight="semibold">{{ Number::currency($account->balance) }}</flux:text>
                    </div>
                @endforeach
            </div>
        </flux:card>
    </div>

    @script
    <script>
        const data = @js($spendingByCategory);
        if (data.length > 0) {
            const ctx = document.getElementById('spendingChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(i => i.name),
                    datasets: [{
                        data: data.map(i => i.total),
                        backgroundColor: [
                            '#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    </script>
    @endscript
</div>
