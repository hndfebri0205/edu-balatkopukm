<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use Illuminate\Console\Command;

class CreateAttendanceSession extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:create {--class= : ID kelas} {--pertemuan=1 : Nomor pertemuan} {--deskripsi= : Deskripsi sesi} {--hours-open=2 : Durasi presensi (jam)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat sesi presensi baru untuk kelas tertentu';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $klassId = $this->option('class');
        $pertemuan = (int) $this->option('pertemuan');
        $deskripsi = $this->option('deskripsi');
        $hoursOpen = (int) $this->option('hours-open');

        if (! $klassId) {
            $this->info('Daftar Kelas Aktif:');
            $classes = Kelas::where('status', 'aktif')->get();

            if ($classes->isEmpty()) {
                $this->error('Tidak ada kelas aktif.');

                return;
            }

            foreach ($classes as $class) {
                $this->line("{$class->id}: {$class->nama} (Mentor: {$class->mentor->name})");
            }

            $klassId = $this->ask('Pilih ID kelas');
        }

        $kelas = Kelas::find($klassId);
        if (! $kelas) {
            $this->error("Kelas dengan ID {$klassId} tidak ditemukan.");

            return;
        }

        if (! $deskripsi) {
            $deskripsi = $this->ask("Deskripsi sesi (default: 'Pertemuan {$pertemuan}')", "Pertemuan {$pertemuan}");
        }

        $mulai = now();
        $selesai = now()->addHours($hoursOpen);
        $deadline = $selesai->format('H:i');

        $this->info("\n--- Preview Sesi Presensi ---");
        $this->table(
            ['Field', 'Nilai'],
            [
                ['Kelas', $kelas->nama],
                ['Pertemuan', $pertemuan],
                ['Deskripsi', $deskripsi],
                ['Mulai', $mulai->format('Y-m-d H:i')],
                ['Selesai', $selesai->format('Y-m-d H:i')],
                ['Deadline', $deadline],
                ['Status', 'aktif'],
            ]
        );

        if (! $this->confirm('Buat sesi presensi ini?')) {
            $this->info('Dibatalkan.');

            return;
        }

        $absensi = Absensi::create([
            'kelas_id' => $kelas->id,
            'pertemuan' => $pertemuan,
            'deskripsi' => $deskripsi,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'deadline' => $deadline,
            'status' => 'aktif',
        ]);

        $enrollments = KelasEnrollment::where('kelas_id', $kelas->id)->get();

        foreach ($enrollments as $enrollment) {
            AbsensiDetail::create([
                'absensi_id' => $absensi->id,
                'peserta_id' => $enrollment->peserta_id,
                'status' => 'pending',
            ]);
        }

        $this->info("\n✅ Sesi presensi berhasil dibuat!");
        $this->line("ID Sesi: {$absensi->id}");
        $this->line("Total peserta: {$enrollments->count()}");
    }
}
