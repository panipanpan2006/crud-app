<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MataKuliahFactory extends Factory
{

    public function definition(): array
    {
        return [
            'nama'     => ucfirst($this->faker->unique()->word(2, true)),
            'sks'      => $this->faker->numberBetween(2, 4),
            // 'dosen_id' => \App\Models\Dosen::factory(),
        ];
    }
}
