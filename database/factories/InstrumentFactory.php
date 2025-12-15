<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InstrumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Piano', 'Guitare', 'Violon', 'Batterie', 'Basse',
                'Saxophone', 'Flûte', 'Trompette', 'Clarinette', 'Violoncelle'
            ]),
        ];
    }
}
