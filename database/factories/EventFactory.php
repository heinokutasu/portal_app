<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+2 months');

        return [
            'user_id'     => User::factory(),
            'title'       => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'start_time'  => $start,
            'end_time'    => fake()->dateTimeBetween($start, '+3 hours'),
            'location'    => fake()->city(),
            'status'      => fake()->randomElement(['draft', 'published', 'cancelled']),
        ];
    }
}
