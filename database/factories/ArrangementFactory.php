<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Partition;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArrangementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => 'Arr. ' . $this->faker->word() . ' - ' . $this->faker->sentence(2),
            'description' => $this->faker->text(),
            'file_audio' => 'audio/demo_' . $this->faker->uuid() . '.mp3',
            'popularity' => $this->faker->numberBetween(0, 500),
            'user_id' => User::factory(),
            'partition_id' => Partition::factory(),
        ];
    }
}
