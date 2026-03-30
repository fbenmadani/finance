<?php

namespace Database\Factories\Finance;

use App\Models\Finance\SavingGoal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SavingGoal>
 */
class SavingGoalFactory extends Factory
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
            'target_amount' => fake()->randomFloat(2, 1000, 50000),
            'current_amount' => fake()->randomFloat(2, 0, 1000),
            'target_date' => fake()->optional()->date(),
        ];
    }
}
