<?php

namespace Database\Factories;

use App\Models\KelasEnrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KelasEnrollment>
 */
class KelasEnrollmentFactory extends Factory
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
            'peserta_id' => null,
            'terdaftar_pada' => now(),
        ];
    }
}
