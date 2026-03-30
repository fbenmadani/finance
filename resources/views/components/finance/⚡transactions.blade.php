<?php
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Finance\Transaction;
use App\Models\Finance\Account;
use App\Models\Finance\Category;
use App\Actions\Finance\CreateTransactionAction;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public ?int $accountId = null;
    public ?int $categoryId = null;

    public bool $showCreateModal = false;

    // Form properties
    public string $amount = '';
    public string $description = '';
    public string $date = '';
    public ?int $formAccountId = null;
    public ?int $formCategoryId = null;

    public function rendering($view): void
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->when($this->search, fn($q) => $q->where('description', 'like', "%{$this->search}%"))
            ->when($this->accountId, fn($q) => $q->where('account_id', $this->accountId))
            ->when($this->categoryId, fn($q) => $q->where('category_id', $this->categoryId))
            ->latest('date')
            ->paginate(20);

        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::where(fn($q) => $q->where('user_id', Auth::id())->orWhereNull('user_id'))->get();

        $view->with([
            'transactions' => $transactions,
            'accounts' => $accounts,
            'categories' => $categories,
        ]);
    }

    public function createTransaction(CreateTransactionAction $action): void
    {
        $this->validate([
            'amount' => 'required|numeric',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'formAccountId' => 'required|exists:finance_accounts,id',
            'formCategoryId' => 'nullable|exists:finance_categories,id',
        ]);

        $action->execute([
            'user_id' => Auth::id(),
            'account_id' => $this->formAccountId,
            'category_id' => $this->formCategoryId,
            'amount' => $this->amount,
            'description' => $this->description,
            'date' => $this->date,
        ]);

        $this->reset(['amount', 'description', 'date', 'formAccountId', 'formCategoryId', 'showCreateModal']);
        
        $this->dispatch('transaction-created');
    }
}
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <flux:heading size="xl">Transactions</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="$set('showCreateModal', true)">Add Transaction</flux:button>
    </div>

    <div class="flex flex-col md:flex-row gap-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Search transactions..." icon="magnifying-glass" class="flex-1" />
        
        <div class="flex gap-4">
            <flux:select wire:model.live="accountId" placeholder="All Accounts" class="w-48">
                <flux:select.option :value="null">All Accounts</flux:select.option>
                @foreach($accounts as $account)
                    <flux:select.option :value="$account->id">{{ $account->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="categoryId" placeholder="All Categories" class="w-48">
                <flux:select.option :value="null">All Categories</flux:select.option>
                @foreach($categories as $category)
                    <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <flux:card class="p-0 overflow-hidden">
        <flux:table :paginate="$transactions">
            <flux:table.columns>
                <flux:table.column>Date</flux:table.column>
                <flux:table.column>Description</flux:table.column>
                <flux:table.column>Category</flux:table.column>
                <flux:table.column>Account</flux:table.column>
                <flux:table.column align="end">Amount</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach($transactions as $transaction)
                    <flux:table.row :key="$transaction->id">
                        <flux:table.cell>{{ $transaction->date->format('M d, Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $transaction->description }}</flux:table.cell>
                        <flux:table.cell>{{ $transaction->category?->name ?? '-' }}</flux:table.cell>
                        <flux:table.cell>{{ $transaction->account->name }}</flux:table.cell>
                        <flux:table.cell align="end">
                            <flux:text weight="semibold" :color="$transaction->amount < 0 ? 'red' : 'green'">
                                {{ Number::currency($transaction->amount) }}
                            </flux:text>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal wire:model="showCreateModal" class="md:w-96 space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg">Add Transaction</flux:heading>
            <flux:text color="zinc">Manually record a new transaction.</flux:text>
        </div>

        <form wire:submit="createTransaction" class="space-y-6">
            <flux:field>
                <flux:label>Description</flux:label>
                <flux:input wire:model="description" placeholder="e.g. Weekly Groceries" />
                <flux:error name="description" />
            </flux:field>

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Amount</flux:label>
                    <flux:input wire:model="amount" type="number" step="0.01" placeholder="0.00" />
                    <flux:error name="amount" />
                </flux:field>

                <flux:field>
                    <flux:label>Date</flux:label>
                    <flux:input wire:model="date" type="date" />
                    <flux:error name="date" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Account</flux:label>
                <flux:select wire:model="formAccountId" placeholder="Select account">
                    @foreach($accounts as $account)
                        <flux:select.option :value="$account->id">{{ $account->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="formAccountId" />
            </flux:field>

            <flux:field>
                <flux:label>Category</flux:label>
                <flux:select wire:model="formCategoryId" placeholder="Select category">
                    <flux:select.option :value="null">No Category</flux:select.option>
                    @foreach($categories as $category)
                        <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="formCategoryId" />
            </flux:field>

            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary">Save Transaction</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
