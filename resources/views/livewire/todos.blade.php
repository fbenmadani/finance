<section class="w-full">
    <div class="mb-6 border-b border-zinc-200 pb-4 dark:border-zinc-700">
        <flux:heading size="xl">{{ __('Todos') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Manage your personal tasks.') }}</flux:text>
    </div>

    <div class="space-y-6">
        <form wire:submit="add" class="flex gap-2">
            <flux:field class="flex-1">
                <flux:input wire:model="title" :placeholder="__('Add a new task...')" required />
                <flux:error name="title" />
            </flux:field>
            <flux:button type="submit" variant="primary" icon="plus">{{ __('Add') }}</flux:button>
        </form>

        <div class="flex items-center justify-between">
            <flux:button.group>
                <flux:button wire:click="$set('filter', 'all')" :variant="$filter === 'all' ? 'filled' : 'ghost'" size="sm">
                    {{ __('All') }}
                </flux:button>
                <flux:button wire:click="$set('filter', 'active')" :variant="$filter === 'active' ? 'filled' : 'ghost'" size="sm">
                    {{ __('Active') }}
                </flux:button>
                <flux:button wire:click="$set('filter', 'completed')" :variant="$filter === 'completed' ? 'filled' : 'ghost'" size="sm">
                    {{ __('Completed') }}
                </flux:button>
            </flux:button.group>

            @if ($this->todos->where('is_completed', true)->count() > 0)
                <flux:button variant="ghost" size="sm" wire:click="clearCompleted" icon="trash">
                    {{ __('Clear Completed') }}
                </flux:button>
            @endif
        </div>

        <div class="space-y-4">
            @forelse ($this->todos as $todo)
                <div wire:key="todo-{{ $todo->id }}" class="flex items-center justify-between rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <div class="flex items-center gap-3">
                        <flux:checkbox wire:click="toggle({{ $todo->id }})" :checked="$todo->is_completed" />
                        <span @class(['text-zinc-900 dark:text-zinc-100', 'line-through text-zinc-500' => $todo->is_completed])>
                            {{ $todo->title }}
                        </span>
                    </div>

                    <flux:button variant="ghost" icon="trash" size="sm" wire:click="delete({{ $todo->id }})" />
                </div>
            @empty
                <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-zinc-300 py-12 dark:border-zinc-600">
                    <flux:icon name="clipboard-document-list" class="size-12 text-zinc-400" />
                    <flux:text class="mt-4">{{ __('No tasks found.') }}</flux:text>
                </div>
            @endforelse
        </div>
    </div>
</section>
