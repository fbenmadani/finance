<?php

use App\Livewire\Todos;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('todos', Todos::class)->name('todos.index');

    Route::livewire('finance', 'finance.dashboard')->name('finance.dashboard');
    Route::livewire('finance/transactions', 'finance.transactions')->name('finance.transactions');
    Route::livewire('finance/budgets', 'finance.budgets')->name('finance.budgets');
    Route::livewire('finance/saving-goals', 'finance.saving-goals')->name('finance.saving-goals');
});

require __DIR__.'/settings.php';
