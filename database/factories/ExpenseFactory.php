<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => \App\Models\ExpenseCategory::factory(),
            'vendor_id' => \App\Models\Vendor::factory(),
            'created_by' => \App\Models\User::factory(),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'date' => fake()->date(),
            'description' => fake()->sentence(),
        ];
    }
}
