<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kelas>
 */
class KelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'nama' => $this->faker->word(),
            'kode_kelas' => strtoupper($this->faker->bothify('??##')),
            'deskripsi' => $this->faker->sentence(),
            'jadwal_hari' => 'Senin',
            'jadwal_jam' => '08:00 - 10:00',
            'mentor_id' => User::factory(),
            'status' => 'aktif',
        ];
    }
}
