<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = Kelas::all();

        foreach ($classes as $kelas) {
            // Create an attendance session for each class
            $absensi = Absensi::create([
                'kelas_id' => $kelas->id,
                'pertemuan' => 1,
                'deskripsi' => "Sesi presensi pertemuan 1 untuk {$kelas->nama}",
                'mulai' => now()->subHours(2),
                'selesai' => now()->addHours(2),
                'deadline' => now()->addMinutes(120)->format('H:i'),
                'status' => 'aktif',
            ]);

            // Create detail records for all enrolled students
            $enrollments = KelasEnrollment::where('kelas_id', $kelas->id)->get();

            foreach ($enrollments as $enrollment) {
                AbsensiDetail::create([
                    'absensi_id' => $absensi->id,
                    'peserta_id' => $enrollment->peserta_id,
                    'status' => 'pending',
                ]);
            }

            echo "✓ Sesi presensi dibuat untuk kelas: {$kelas->nama}\n";
        }

        echo "\n✅ Seeder absensi selesai!\n";
    }
}
