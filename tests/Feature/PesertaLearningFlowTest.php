<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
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

    private function fakeScreenshot(string $filename = 'bukti.png'): UploadedFile
    {
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($filename, $pngBytes);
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

        // Without screenshot proof, pretest cannot be completed and materials remain locked
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]))
            ->assertSessionHasErrors('file');
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]))
            ->assertForbidden();

        // With screenshot proof, pretest completes and unlocks materials
        $pretestProof = $this->fakeScreenshot('bukti-pretest.png');
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => $pretestProof,
        ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $pretestSubmission = QuizSubmission::where('quiz_id', $this->pretest->id)
            ->where('peserta_id', $this->peserta->id)
            ->firstOrFail();
        Storage::disk('public')->assertExists($pretestSubmission->file);

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Pembelajaran Mandiri')
            ->assertSee('Bukti Terunggah');

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]))
            ->assertRedirect();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Diskusi');

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->discussion]))
            ->assertRedirect();

        // Without screenshot proof, posttest cannot be completed
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]))
            ->assertSessionHasErrors('file');

        $posttestProof = $this->fakeScreenshot('bukti-posttest.png');
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]), [
            'quiz_id' => $this->posttest->id,
            'file' => $posttestProof,
        ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $posttestSubmission = QuizSubmission::where('quiz_id', $this->posttest->id)
            ->where('peserta_id', $this->peserta->id)
            ->firstOrFail();
        Storage::disk('public')->assertExists($posttestSubmission->file);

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
    public function pretest_and_posttest_render_inline_on_kelas_page_and_old_quiz_route_is_removed(): void
    {
        $this->assertFalse(Route::has('peserta.kelas.quiz.index'));
        $this->assertFileDoesNotExist(resource_path('views/peserta/quiz/index.blade.php'));

        $program = Program::create([
            'nama' => 'Program Quiz Detail',
            'deskripsi' => 'Program untuk tampilan detail quiz inline',
        ]);

        $kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Quiz Detail',
            'deskripsi' => 'Kelas untuk pengujian tampilan inline pretest dan posttest',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => true,
                'materials' => false,
                'discussion' => false,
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

        $pretest = Quiz::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Quiz Pemahaman Dasar',
            'deskripsi' => 'Kerjakan form lalu unggah screenshot hasil Anda.',
            'tipe' => 'pretest',
            'url' => 'https://forms.gle/contoh-pretest',
            'waktu_pengerjaan' => 25,
            'nilai_maksimal' => 100,
            'random_soal' => true,
            'auto_grade' => true,
            'status' => 'aktif',
        ]);

        $posttest = Quiz::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Post Test Evaluasi Akhir',
            'deskripsi' => 'Unggah bukti pengerjaan post test.',
            'tipe' => 'posttest',
            'url' => 'https://forms.gle/contoh-posttest',
            'waktu_pengerjaan' => 30,
            'nilai_maksimal' => 100,
            'random_soal' => false,
            'auto_grade' => true,
            'status' => 'aktif',
        ]);

        $this->actingAs($this->peserta);

        $this->get('/peserta/kelas/'.$kelas->id.'/quiz/'.$pretest->id)
            ->assertNotFound();

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Quiz Pemahaman Dasar')
            ->assertSee('Kerjakan form lalu unggah screenshot hasil Anda.')
            ->assertSee('https://forms.gle/contoh-pretest', false)
            ->assertSee('Unggah Bukti Screenshot Pengerjaan Pretest')
            ->assertSee(route('peserta.kelas.quiz.complete', [$kelas, $pretest]), false)
            ->assertSee('Post Test Evaluasi Akhir')
            ->assertSee('https://forms.gle/contoh-posttest', false)
            ->assertSee('Unggah Bukti Screenshot Pengerjaan Post Test')
            ->assertSee(route('peserta.kelas.quiz.complete', [$kelas, $posttest]), false);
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

        $this->get(route('peserta.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Alternatif')
            ->assertSee('Isi diskusi alternatif')
            ->assertSee('Balas');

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

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'file' => $this->fakeScreenshot('pretest.png'),
        ]);
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]));
        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->discussion]));
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->posttest]), [
            'file' => $this->fakeScreenshot('posttest.png'),
        ]);

        $this->get(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]))
            ->assertStatus(403);
    }

    #[Test]
    public function quiz_proof_upload_validates_files_replaces_old_proof_and_respects_authorization(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $otherPeserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);

        $otherProgram = Program::create([
            'nama' => 'Program Lain',
            'deskripsi' => 'Program pembanding',
        ]);
        $otherKelas = Kelas::create([
            'program_id' => $otherProgram->id,
            'nama' => 'Kelas Lain',
            'deskripsi' => 'Kelas pembanding',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 20,
            'peserta_terdaftar' => 0,
            'status' => 'aktif',
        ]);
        $otherQuiz = Quiz::create([
            'kelas_id' => $otherKelas->id,
            'judul' => 'Quiz Kelas Lain',
            'tipe' => 'pretest',
            'status' => 'aktif',
        ]);

        // 1. Locked pretest rejects upload with 403 and stores nothing
        $this->actingAs($this->peserta);
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => $this->fakeScreenshot('locked.png'),
        ])->assertForbidden();
        $this->assertDatabaseCount('quiz_submissions', 0);

        // 2. Non-enrolled peserta receives 403
        $this->actingAs($otherPeserta);
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'file' => $this->fakeScreenshot('outsider.png'),
        ])->assertForbidden();

        // 3. Complete attendance so pretest unlocks
        $this->actingAs($this->peserta);
        $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ])->assertRedirect();

        // 4. Cross-class quiz returns 404
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $otherQuiz]), [
            'file' => $this->fakeScreenshot('cross.png'),
        ])->assertNotFound();

        // 5. Invalid MIME type & oversized file rejected
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('file');

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => UploadedFile::fake()->create('huge.png', 10241, 'image/png'),
        ])->assertSessionHasErrors('file');

        // 6. Valid upload succeeds, then replacing deletes old file
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => $this->fakeScreenshot('bukti-v1.png'),
        ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $submission = QuizSubmission::where('quiz_id', $this->pretest->id)
            ->where('peserta_id', $this->peserta->id)
            ->firstOrFail();
        $oldPath = $submission->file;
        Storage::disk('public')->assertExists($oldPath);

        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => UploadedFile::fake()->create('bukti-v2.pdf', 150, 'application/pdf'),
        ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $submission->refresh();
        $this->assertNotSame($oldPath, $submission->file);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($submission->file);

        // 7. Mentor and Admin see the submitted proof on their class views
        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Bukti Pengerjaan Peserta (1)')
            ->assertSee($this->peserta->name);

        $this->actingAs($admin)
            ->get(route('admin.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Bukti Pengerjaan Peserta (1)')
            ->assertSee($this->peserta->name);

        // 8. Deleting quiz removes stored proof file
        $currentPath = $submission->file;
        $this->actingAs($this->mentor)
            ->delete(route('mentor.kelas.quiz.destroy', [$this->kelas, $this->pretest]))
            ->assertRedirect();

        Storage::disk('public')->assertMissing($currentPath);
        $this->assertDatabaseMissing('quiz_submissions', ['id' => $submission->id]);
    }

    #[Test]
    public function multiple_pretests_require_all_proofs_before_unlocking_materials_and_pdf_missing_files_render_safely(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);

        $secondPretest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Pretest Lanjutan',
            'deskripsi' => 'Kerjakan form di https://forms.gle/pretest-dua.',
            'tipe' => 'pretest',
            'waktu_pengerjaan' => 20,
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);

        // Extracted URL trims trailing period cleanly
        $this->assertSame('https://forms.gle/pretest-dua', $secondPretest->quiz_url);

        $this->actingAs($this->peserta);
        $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ])->assertRedirect();

        // Upload proof for first pretest only -> materials still locked, second pretest does NOT show Selesai
        $this->post(route('peserta.kelas.quiz.complete', [$this->kelas, $this->pretest]), [
            'quiz_id' => $this->pretest->id,
            'file' => UploadedFile::fake()->create('pretest-1.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]))
            ->assertForbidden();

        $this->get(route('peserta.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Bukti Terunggah')
            ->assertSee('Kirim Bukti &amp; Selesaikan Pretest', false);

        // Mentor sees PDF metadata in quiz-proof-list
        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Bukti Pengerjaan Peserta (1)')
            ->assertSee('PDF');

        // Delete the stored PDF manually to verify missing-file fallback on mentor & peserta views
        $submission = QuizSubmission::where('quiz_id', $this->pretest->id)->firstOrFail();
        Storage::disk('public')->delete($submission->file);

        $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.show', $this->kelas))
            ->assertOk()
            ->assertSee('Berkas bukti tidak ditemukan di penyimpanan server.');

        // Upload proof for second pretest -> now all pretests submitted and materials unlock
        $this->actingAs($this->peserta)
            ->post(route('peserta.kelas.quiz.complete', [$this->kelas, $secondPretest]), [
                'quiz_id' => $secondPretest->id,
                'file' => $this->fakeScreenshot('pretest-2.png'),
            ])->assertRedirect(route('peserta.kelas.show', $this->kelas));

        $this->get(route('peserta.kelas.materi.view', [$this->kelas, $this->materi]))
            ->assertRedirect();

        // Admin deleting the entire class cleans up quiz submission files
        $secondSubmission = QuizSubmission::where('quiz_id', $secondPretest->id)->firstOrFail();
        $secondPath = $secondSubmission->file;
        Storage::disk('public')->assertExists($secondPath);

        $this->actingAs($admin)
            ->delete(route('admin.kelas.destroy', $this->kelas))
            ->assertRedirect(route('admin.kelas.index'));

        Storage::disk('public')->assertMissing($secondPath);
        $this->assertDatabaseMissing('quiz_submissions', ['id' => $secondSubmission->id]);
    }
}
