<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\BoardCategory;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'created_by' => User::factory(),
            'assigned_to' => User::factory(),
            'title' => fake()->optional(0.7)->words(rand(1, 3), true),
            'description' => fake()->optional()->sentences(rand(1, 4), true),
            'due_date' => fake()->optional()->dateTime(),
            'category_id' => BoardCategory::factory(),
        ];
    }
}
