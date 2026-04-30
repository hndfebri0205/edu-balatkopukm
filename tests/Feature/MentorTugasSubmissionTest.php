<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Program;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MentorTugasSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private User $mentor;

    private User $peserta;

    private Kelas $kelas;

    private Tugas $tugas;

    private TugasSubmission $submission;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);
        $this->peserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);

        $program = Program::create([
            'nama' => 'Program Mentor',
            'deskripsi' => 'Program untuk pengujian mentor',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Mentor',
            'deskripsi' => 'Kelas untuk pengujian penilaian tugas',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 20,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        $this->tugas = Tugas::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Tugas Mentor',
            'deskripsi' => 'Kerjakan dengan detail',
            'deadline' => now()->addDay(),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);

        $storedFile = UploadedFile::fake()->create('jawaban.pdf', 256, 'application/pdf')->store('tugas-submissions', 'public');

        $this->submission = TugasSubmission::create([
            'tugas_id' => $this->tugas->id,
            'peserta_id' => $this->peserta->id,
            'file' => $storedFile,
            'komentar' => 'https://example.com/tugas',
            'submitted_at' => now(),
        ]);
    }

    public function test_mentor_can_view_task_submissions_and_grade_form(): void
    {
        $response = $this->actingAs($this->mentor)
            ->get(route('mentor.kelas.tugas.show', [$this->kelas, $this->tugas]));

        $response->assertOk();
        $response->assertSee('Penilaian Tugas');
        $response->assertSee('Nilai Pengumpulan');
        $response->assertSee($this->peserta->name);
    }

    public function test_mentor_can_grade_task_submission_with_manual_score(): void
    {
        $response = $this->actingAs($this->mentor)
            ->put(route('mentor.kelas.tugas.submissions.grade', [$this->kelas, $this->tugas, $this->submission]), [
                'nilai_mentor' => 87,
                'catatan_mentor' => 'Jawaban sudah baik, tinggal rapikan struktur.',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tugas_submissions', [
            'id' => $this->submission->id,
            'nilai_mentor' => 87,
            'catatan_mentor' => 'Jawaban sudah baik, tinggal rapikan struktur.',
            'dinilai_oleh' => $this->mentor->id,
        ]);
    }
}
