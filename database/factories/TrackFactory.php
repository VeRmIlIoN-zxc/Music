<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Listener;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['draft', 'published']);
        return [
            'listener_id'  => Listener::factory(),
            'genre_id'     => Genre::factory(),
            'title'        => fake()->sentence(3),
            'description'  => fake()->paragraph(),
            'duration'     => fake()->numberBetween(60, 600),
            'status'       => $status,
            'published_at' => $status === 'published' ? now() : null,
        ];
    }
}
