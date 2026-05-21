<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PesertaLearningFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $mentor;

    private User $peserta;

    private Kelas $kelas;

    private Absensi $absensi;

    private Quiz $pretest;

    private Quiz $posttest;

    private Materi $materi;

    private Tugas $tugas;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mentor = User::factory()->create(['role' => 'mentor']);
        $this->peserta = User::factory()->create(['role' => 'peserta']);

        $program = Program::create([
            'nama' => 'Program Flow',
            'deskripsi' => 'Program untuk alur belajar',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Flow',
            'deskripsi' => 'Kelas untuk validasi alur belajar',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        $this->absensi = Absensi::create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
            'deskripsi' => 'Presensi awal',
            'mulai' => now()->subHour(),
            'selesai' => now()->addHour(),
            'deadline' => now()->addHour()->format('H:i:s'),
            'status' => 'aktif',
        ]);

        $this->pretest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Pretest Dasar',
            'deskripsi' => 'Pretest pembuka',
            'tipe' => 'pretest',
            'waktu_pengerjaan' => 30,
            'nilai_maksimal' => 100,
            'random_soal' => false,
            'auto_grade' => true,
            'status' => 'aktif',
        ]);

        $this->posttest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Post Test Dasar',
            'deskripsi' => 'Post test penutup',
            'tipe' => 'posttest',
            'waktu_pengerjaan' => 30,
            'nilai_maksimal' => 100,
            'random_soal' => false,
            'auto_grade' => true,
            'status' => 'aktif',
        ]);

        $this->materi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Materi Inti',
            'isi' => 'Isi materi inti',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        $this->tugas = Tugas::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Tugas Akhir',
            'deskripsi' => 'Tugas penugasan',
            'deadline' => now()->addDay(),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);
    }

    #[Test]
    public function learning_sections_unlock_in_order(): void
    {
        $this->actingAs($this->peserta);

        $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ])->assertRedirect(route('peserta.absensi.index'));

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Pretest');

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Pembelajaran Mandiri');

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Diskusi');

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Evaluasi');

        $this->post(route('peserta.kelas.evaluasi.submit', $this->kelas))
            ->assertRedirect();

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]))
            ->assertOk()
            ->assertSee('Tugas Akhir');
    }

    #[Test]
    public function assignment_stays_locked_before_evaluation_is_submitted(): void
    {
        $this->actingAs($this->peserta);

        $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ]);

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]));
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]));
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]));

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]))
            ->assertStatus(403);
    }
}
