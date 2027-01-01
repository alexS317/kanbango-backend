<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\BoardCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoardCategory>
 */
class BoardCategoryFactory extends Factory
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
            'name' => fake()->optional()->words(rand(1, 2), true),
            'position' => fake()->randomNumber(),
            'color' => fake()->optional()->hexColor(),
        ];
    }
}
