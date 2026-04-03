<?php

namespace Database\Factories;

use App\Models\LaunchpadTask;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LaunchpadTaskFactory extends Factory
{
    protected $model = LaunchpadTask::class;

    public function definition(): array
    {
        return [
            'token' => (string) Str::uuid(),
            'stripe_payment_id' => 'cs_test_' . fake()->unique()->bothify('??????????'),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'status' => 'active',
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }
}
