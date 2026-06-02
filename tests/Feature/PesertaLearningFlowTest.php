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

    private Materi $discussion;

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

        $this->discussion = Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Diskusi: Refleksi',
            'isi' => 'Isi diskusi refleksi',
            'pertemuan' => 2,
            'tipe' => 'artikel',
            'urutan' => 2,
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

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->discussion]))
            ->assertRedirect();

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Evaluasi');
        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Tidak ada evaluasi.');

        $this->post(route('peserta.kelas.evaluasi.submit', $this->kelas))
            ->assertRedirect();

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]))
            ->assertOk()
            ->assertSee('Tugas Akhir');
    }

    #[Test]
    public function quiz_page_uses_a_card_layout_and_exposes_access_link(): void
    {
        $program = Program::create([
            'nama' => 'Program Quiz Detail',
            'deskripsi' => 'Program untuk tampilan detail quiz',
        ]);

        $kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Quiz Detail',
            'deskripsi' => 'Kelas untuk pengujian halaman quiz',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => true,
                'materials' => true,
                'discussion' => true,
                'posttest' => true,
                'evaluation' => true,
            ],
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta->id,
            'kelas_id' => $kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        $quiz = Quiz::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Quiz Pemahaman Dasar',
            'deskripsi' => 'Gunakan halaman ini untuk membuka quiz.',
            'tipe' => 'pretest',
            'waktu_pengerjaan' => 25,
            'nilai_maksimal' => 100,
            'random_soal' => true,
            'auto_grade' => true,
            'status' => 'aktif',
        ]);

        $quiz->questions()->create([
            'pertanyaan' => 'Apa itu quiz?',
            'tipe' => 'pilgan',
            'urutan' => 1,
        ]);

        $this->actingAs($this->peserta);

        $this->get(route('peserta.kelas.quiz.index', [$kelas, $quiz]))
            ->assertOk()
            ->assertSee('Ruang Quiz')
            ->assertSee('Quiz Pemahaman Dasar')
            ->assertSee('Akses Quiz')
            ->assertSee('Durasi pengerjaan')
            ->assertSee('Jumlah soal');
    }

    #[Test]
    public function configured_flow_can_skip_attendance_pretest_and_posttest(): void
    {
        $program = Program::create([
            'nama' => 'Program Flow Alternatif',
            'deskripsi' => 'Program dengan alur yang disesuaikan',
        ]);

        $kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Flow Alternatif',
            'deskripsi' => 'Kelas untuk alur yang bisa dilewati',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => true,
                'discussion' => true,
                'posttest' => false,
                'evaluation' => true,
            ],
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta->id,
            'kelas_id' => $kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        $materi = Materi::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Materi Alternatif',
            'isi' => 'Isi materi alternatif',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        $discussion = Materi::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Diskusi: Alternatif',
            'isi' => 'Isi diskusi alternatif',
            'pertemuan' => 2,
            'tipe' => 'artikel',
            'urutan' => 2,
        ]);

        $tugas = Tugas::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Tugas Alternatif',
            'deskripsi' => 'Tugas setelah evaluasi',
            'deadline' => now()->addDay(),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);

        $this->actingAs($this->peserta);

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Materi Alternatif');

        $this->get(route('peserta.kelas.materi.view', [$kelas, $materi]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Diskusi');

        $this->get(route('peserta.kelas.materi.view', [$kelas, $discussion]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Evaluasi');

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Tidak ada evaluasi.');

        $this->get(route('peserta.kelas.diskusi.index', [$kelas, $discussion]))
            ->assertOk()
            ->assertSee('Ruang Diskusi')
            ->assertSee('Alternatif')
            ->assertSee('Sudah dibuka');

        $this->post(route('peserta.kelas.evaluasi.submit', $kelas))
            ->assertRedirect();

        $this->get(route('peserta.kelas.tugas.show', [$kelas, $tugas]))
            ->assertOk()
            ->assertSee('Tugas Alternatif');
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
