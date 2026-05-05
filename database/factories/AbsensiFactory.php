<?php

namespace Database\Factories;

use App\Models\Absensi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Absensi>
 */
class AbsensiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kelas_id' => null,
            'pertemuan' => 1,
            'deskripsi' => $this->faker->sentence(),
            'mulai' => now()->addMinutes(30),
            'selesai' => now()->addMinutes(90),
            'status' => 'aktif',
            'deadline' => now()->addMinutes(120),
        ];
    }
}
