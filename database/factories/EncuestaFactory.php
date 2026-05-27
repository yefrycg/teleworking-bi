<?php

namespace Database\Factories;

use App\Models\Encuesta;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EncuestaFactory extends Factory
{
    protected $model = Encuesta::class;

    public function definition(): array
    {
        return [
            'token' => Str::random(40),
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
        ];
    }
}
