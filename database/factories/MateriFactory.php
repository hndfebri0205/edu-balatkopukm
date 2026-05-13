<?php

namespace Database\Factories;

use App\Models\Materi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Materi>
 */
class MateriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kelas_id' => \App\Models\Kelas::factory(),
            'judul' => $this->faker->word(),
            'isi' => $this->faker->sentence(),
            'pertemuan' => $this->faker->numberBetween(1, 10),
            'tipe' => $this->faker->randomElement(['pdf', 'ppt', 'video', 'link', 'artikel']),
            'urutan' => 1,
        ];
    }
}
