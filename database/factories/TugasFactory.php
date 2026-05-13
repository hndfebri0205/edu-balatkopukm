<?php

namespace Database\Factories;

use App\Models\Tugas;
use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tugas>
 */
class TugasFactory extends Factory
{
    protected $model = Tugas::class;

    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::factory(),
            'judul' => $this->faker->sentence(3),
            'deskripsi' => $this->faker->paragraph(),
            'deadline' => $this->faker->dateTimeBetween('now', '+1 month'),
            'nilai_maksimal' => $this->faker->numberBetween(10, 100),
            'status' => $this->faker->randomElement(['draft', 'aktif', 'selesai']),
        ];
    }
}
