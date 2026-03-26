<?php

use App\Models\Todo;
use App\Models\User;
use Livewire\Livewire;

it('requires authentication to view todos', function () {
    $this->get(route('todos.index'))
        ->assertRedirect(route('login'));
});

it('can see the todos page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('todos.index'))
        ->assertSuccessful();
});

it('can add a todo', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->set('title', 'Test Task')
        ->call('add')
        ->assertSet('title', '');

    $this->assertDatabaseHas('todos', [
        'user_id' => $user->id,
        'title' => 'Test Task',
        'is_completed' => false,
    ]);
});

it('can toggle a todo', function () {
    $user = User::factory()->create();
    $todo = Todo::factory()->create([
        'user_id' => $user->id,
        'is_completed' => false,
    ]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->call('toggle', $todo->id);

    expect($todo->fresh()->is_completed)->toBeTrue();

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->call('toggle', $todo->id);

    expect($todo->fresh()->is_completed)->toBeFalse();
});

it('can delete a todo', function () {
    $user = User::factory()->create();
    $todo = Todo::factory()->create([
        'user_id' => $user->id,
    ]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->call('delete', $todo->id);

    $this->assertDatabaseMissing('todos', [
        'id' => $todo->id,
    ]);
});

it('can only see its own todos', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Todo::factory()->create(['user_id' => $user1->id, 'title' => 'User 1 Task']);
    Todo::factory()->create(['user_id' => $user2->id, 'title' => 'User 2 Task']);

    Livewire::actingAs($user1)
        ->test(\App\Livewire\Todos::class)
        ->assertSee('User 1 Task')
        ->assertDontSee('User 2 Task');
});

it('can clear completed todos', function () {
    $user = User::factory()->create();
    Todo::factory()->create(['user_id' => $user->id, 'is_completed' => true]);
    Todo::factory()->create(['user_id' => $user->id, 'is_completed' => false]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->call('clearCompleted');

    expect(Todo::where('user_id', $user->id)->count())->toBe(1);
    expect(Todo::where('user_id', $user->id)->first()->is_completed)->toBeFalse();
});

it('can filter todos', function () {
    $user = User::factory()->create();
    Todo::factory()->create(['user_id' => $user->id, 'title' => 'Active Task', 'is_completed' => false]);
    Todo::factory()->create(['user_id' => $user->id, 'title' => 'Completed Task', 'is_completed' => true]);

    Livewire::actingAs($user)
        ->test(\App\Livewire\Todos::class)
        ->set('filter', 'active')
        ->assertSee('Active Task')
        ->assertDontSee('Completed Task')
        ->set('filter', 'completed')
        ->assertDontSee('Active Task')
        ->assertSee('Completed Task');
});
