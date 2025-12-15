<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Arrangement;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(2),
            'content' => $this->faker->paragraph(),
            'rating' => $this->faker->numberBetween(1, 5),
            'user_id' => User::factory(),
            'arrangement_id' => Arrangement::factory(),
        ];
    }
}
