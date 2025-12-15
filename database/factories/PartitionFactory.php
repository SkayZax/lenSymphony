<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartitionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'composer' => $this->faker->name(),
            'description' => $this->faker->paragraph(),
            'genre' => $this->faker->randomElement(['Classique', 'Jazz', 'Rock', 'Pop', 'Metal']),
            'file_musicxml' => 'partitions/score_' . $this->faker->uuid() . '.xml',
            'file_pdf' => 'partitions/score_' . $this->faker->uuid() . '.pdf',
            'popularity' => $this->faker->numberBetween(0, 1000),
            'user_id' => User::factory(), // Créera un user si aucun n'est fourni via recycle()
        ];
    }
}
