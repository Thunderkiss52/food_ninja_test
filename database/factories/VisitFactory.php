<?php

namespace Database\Factories;

use App\Models\ShortLink;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitFactory extends Factory
{
    protected $model = Visit::class;

    public function definition(): array
    {
        return [
            'short_link_id' => ShortLink::factory(),
            'ip_address' => $this->faker->ipv4(),
            'visited_at' => now(),
        ];
    }
}
