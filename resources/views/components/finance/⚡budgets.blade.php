<?php
use Livewire\Component;
use App\Models\Finance\Budget;
use App\Models\Finance\Category;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public bool $showCreateModal = false;

    // Form properties
    public string $amount = '';
    public string $period = 'monthly';
    public int $warnAt = 80;
    public ?int $categoryId = null;

    public function rendering($view): void
    {
        $budgets = Budget::where('user_id', Auth::id())->with('category')->get();
        $categories = Category::where(fn($q) => $q->where('user_id', Auth::id())->orWhereNull('user_id'))->get();

        $view->with([
            'budgets' => $budgets,
            'categories' => $categories,
        ]);
    }

    public function createBudget(): void
    {
        $this->validate([
            'amount' => 'required|numeric|min:0',
            'period' => 'required|in:monthly,yearly',
            'warnAt' => 'required|integer|min:0|max:100',
            'categoryId' => 'required|exists:finance_categories,id',
        ]);

        Budget::create([
            'user_id' => Auth::id(),
            'category_id' => $this->categoryId,
            'amount' => $this->amount,
            'period' => $this->period,
            'warn_at' => $this->warnAt,
        ]);

        $this->reset(['amount', 'period', 'warnAt', 'categoryId', 'showCreateModal']);
    }
}
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <flux:heading size="xl">Budgets</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="$set('showCreateModal', true)">Create Budget</flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($budgets as $budget)
            @php 
                $spending = $budget->getCurrentSpending();
                $percentage = $budget->getProgressPercentage();
                $color = $percentage >= 100 ? 'red' : ($percentage >= $budget->warn_at ? 'yellow' : 'blue');
            @endphp
            <flux:card class="space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <flux:heading size="lg">{{ $budget->category->name }}</flux:heading>
                        <flux:text color="zinc">{{ ucfirst($budget->period) }} Budget</flux:text>
                    </div>
                    <div class="text-right">
                        <flux:text weight="semibold" size="lg">{{ Number::currency($spending) }}</flux:text>
                        <flux:text size="sm" color="zinc">of {{ Number::currency($budget->amount) }}</flux:text>
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between text-xs">
                        <flux:text color="zinc">{{ $percentage }}% spent</flux:text>
                        <flux:text color="zinc">{{ Number::currency(max(0, $budget->amount - $spending)) }} remaining</flux:text>
                    </div>
                    <div class="w-full bg-zinc-100 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 @{{ [
                            'red' => 'bg-red-500',
                            'yellow' => 'bg-yellow-500',
                            'blue' => 'bg-blue-500',
                        ][$color] }}" style="width: @{{ min(100, $percentage) }}%"></div>
                    </div>
                </div>
            </flux:card>
        @endforeach
    </div>

    <flux:modal wire:model="showCreateModal" class="md:w-96 space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg">Create Budget</flux:heading>
            <flux:text color="zinc">Set a spending limit for a category.</flux:text>
        </div>

        <form wire:submit="createBudget" class="space-y-6">
            <flux:field>
                <flux:label>Category</flux:label>
                <flux:select wire:model="categoryId" placeholder="Select category">
                    @foreach($categories as $category)
                        <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="categoryId" />
            </flux:field>

            <flux:field>
                <flux:label>Budget Amount</flux:label>
                <flux:input wire:model="amount" type="number" step="0.01" placeholder="0.00" />
                <flux:error name="amount" />
            </flux:field>

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Period</flux:label>
                    <flux:select wire:model="period">
                        <flux:select.option value="monthly">Monthly</flux:select.option>
                        <flux:select.option value="yearly">Yearly</flux:select.option>
                    </flux:select>
                    <flux:error name="period" />
                </flux:field>

                <flux:field>
                    <flux:label>Warning Threshold (%)</flux:label>
                    <flux:input wire:model="warnAt" type="number" />
                    <flux:error name="warnAt" />
                </flux:field>
            </div>

            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary">Save Budget</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
