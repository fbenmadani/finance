<?php

namespace Database\Factories\Finance;

use App\Models\Finance\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement(['checking', 'savings', 'credit', 'cash']),
            'balance' => fake()->randomFloat(2, 0, 10000),
            'currency' => 'USD',
        ];
    }
}
