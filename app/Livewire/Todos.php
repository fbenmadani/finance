<?php

namespace App\Livewire;

use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Todos')]
class Todos extends Component
{
    public string $title = '';

    public string $filter = 'all';

    /**
     * Add a new todo for the current user.
     */
    public function add(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
        ]);

        Auth::user()->todos()->create([
            'title' => $this->title,
            'is_completed' => false,
        ]);

        $this->title = '';
    }

    /**
     * Toggle the completion status of a todo.
     */
    public function toggle(Todo $todo): void
    {
        $this->authorize('update', $todo);

        $todo->update([
            'is_completed' => ! $todo->is_completed,
        ]);
    }

    /**
     * Delete a todo.
     */
    public function delete(Todo $todo): void
    {
        $this->authorize('delete', $todo);

        $todo->delete();
    }

    /**
     * Clear all completed todos for the current user.
     */
    public function clearCompleted(): void
    {
        Auth::user()->todos()->where('is_completed', true)->delete();
    }

    /**
     * Get the filtered todos for the current user.
     */
    #[Computed]
    public function todos()
    {
        $query = Auth::user()->todos()->latest();

        if ($this->filter === 'active') {
            $query->where('is_completed', false);
        } elseif ($this->filter === 'completed') {
            $query->where('is_completed', true);
        }

        return $query->get();
    }

    /**
     * Render the component.
     */
    public function render()
    {
        return view('livewire.todos');
    }
}
