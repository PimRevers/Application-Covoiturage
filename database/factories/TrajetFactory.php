<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trajet>
 */
class TrajetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date_time_depart' => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'date_time_arrivee' => $this->faker->dateTimeBetween('+1 week', '+2 weeks')
        ];
    }
}
