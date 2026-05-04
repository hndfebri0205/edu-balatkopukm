<?php

namespace Database\Factories;

use App\Models\AbsensiDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AbsensiDetail>
 */
class AbsensiDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'absensi_id' => null,
            'peserta_id' => null,
            'status' => 'pending',
        ];
    }
}
