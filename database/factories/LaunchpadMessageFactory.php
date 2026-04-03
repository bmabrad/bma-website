<?php

namespace Database\Factories;

use App\Models\LaunchpadMessage;
use App\Models\LaunchpadSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class LaunchpadMessageFactory extends Factory
{
    protected $model = LaunchpadMessage::class;

    public function definition(): array
    {
        return [
            'session_id' => LaunchpadSession::factory(),
            'role' => fake()->randomElement(['user', 'assistant']),
            'content' => fake()->paragraph(),
            'step' => null,
        ];
    }

    public function user(): static
    {
        return $this->state(['role' => 'user']);
    }

    public function assistant(): static
    {
        return $this->state(['role' => 'assistant']);
    }
}
