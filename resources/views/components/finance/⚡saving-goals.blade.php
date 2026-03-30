<?php
use Livewire\Component;
use App\Models\Finance\SavingGoal;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public bool $showCreateModal = false;

    // Form properties
    public string $name = '';
    public string $targetAmount = '';
    public string $currentAmount = '0';
    public ?string $targetDate = null;

    public function rendering($view): void
    {
        $goals = SavingGoal::where('user_id', Auth::id())->get();

        $view->with([
            'goals' => $goals,
        ]);
    }

    public function createGoal(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'targetAmount' => 'required|numeric|min:0',
            'currentAmount' => 'required|numeric|min:0',
            'targetDate' => 'nullable|date',
        ]);

        SavingGoal::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
            'target_amount' => $this->targetAmount,
            'current_amount' => $this->currentAmount,
            'target_date' => $this->targetDate,
        ]);

        $this->reset(['name', 'targetAmount', 'currentAmount', 'targetDate', 'showCreateModal']);
    }
}
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <flux:heading size="xl">Saving Goals</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="$set('showCreateModal', true)">Add Goal</flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($goals as $goal)
            @php 
                $percentage = $goal->progress_percentage;
                $color = $percentage >= 100 ? 'green' : 'blue';
            @endphp
            <flux:card class="space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <flux:heading size="lg">{{$goal->name}} </flux:heading>
                        @if($goal->target_date)
                            <flux:text color="zinc" size="sm">Target: {{ $goal->target_date->format('M d, Y') }}</flux:text>
                        @endif
                        
                    </div>
                    <div class="text-right">
                        <flux:text weight="semibold" size="lg">{{ Number::currency($goal->current_amount) }}</flux:text>
                        <flux:text size="sm" color="zinc">of {{ Number::currency($goal->target_amount) }}</flux:text>
                    </div>
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between text-xs">
                        <flux:text color="zinc">{{ $percentage }}% complete</flux:text>
                        <flux:text color="zinc">{{ Number::currency(max(0, $goal->target_amount - $goal->current_amount)) }} to go</flux:text>
                    </div>
                    <div class="w-full bg-zinc-100 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 @{{ $color === 'green' ? 'bg-green-500' : 'bg-blue-500' }}" style="width: @{{ min(100, $percentage) }}%"></div>
                    </div>
                </div>
            </flux:card>
        @endforeach
    </div>

    <flux:modal wire:model="showCreateModal" class="md:w-96 space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg">Add Saving Goal</flux:heading>
            <flux:text color="zinc">Track your progress towards a goal.</flux:text>
        </div>

        <form wire:submit="createGoal" class="space-y-6">
            <flux:field>
                <flux:label>Goal Name</flux:label>
                <flux:input wire:model="name" placeholder="e.g. Dream House" />
                <flux:error name="name" />
            </flux:field>

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Target Amount</flux:label>
                    <flux:input wire:model="targetAmount" type="number" step="0.01" placeholder="0.00" />
                    <flux:error name="targetAmount" />
                </flux:field>

                <flux:field>
                    <flux:label>Current Savings</flux:label>
                    <flux:input wire:model="currentAmount" type="number" step="0.01" placeholder="0.00" />
                    <flux:error name="currentAmount" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Target Date (Optional)</flux:label>
                <flux:input wire:model="targetDate" type="date" />
                <flux:error name="targetDate" />
            </flux:field>

            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary">Save Goal</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
