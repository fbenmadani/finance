<?php

namespace Database\Factories\Finance;

use App\Models\Finance\Budget;
use App\Models\Finance\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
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
            'category_id' => Category::factory(),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'period' => 'monthly',
            'warn_at' => 80,
        ];
    }
}
