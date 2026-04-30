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

class TugasSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private User $mentor;

    private User $peserta;

    private Kelas $kelas;

    private Tugas $tugas;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);
        $this->peserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);

        $program = Program::create([
            'nama' => 'Program Uji',
            'deskripsi' => 'Program untuk tugas submission test',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Submission',
            'deskripsi' => 'Kelas untuk submission test',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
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
            'judul' => 'Tugas 1',
            'deskripsi' => 'Kerjakan dengan baik',
            'deadline' => now()->addDay(),
            'nilai_maksimal' => 100,
            'status' => 'aktif',
        ]);
    }

    public function test_peserta_can_view_task_submission_page(): void
    {
        $response = $this->actingAs($this->peserta)
            ->get(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]));

        $response->assertOk();
        $response->assertSee('Kumpulkan Tugas');
        $response->assertSee($this->tugas->judul);
    }

    public function test_peserta_can_submit_task_with_text_link_only(): void
    {
        $response = $this->actingAs($this->peserta)
            ->post(route('peserta.kelas.tugas.submit', [$this->kelas, $this->tugas]), [
                'komentar' => 'https://drive.google.com/file/d/abc123',
            ]);

        $response->assertRedirect(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]));

        $this->assertDatabaseHas('tugas_submissions', [
            'tugas_id' => $this->tugas->id,
            'peserta_id' => $this->peserta->id,
            'file' => null,
            'komentar' => 'https://drive.google.com/file/d/abc123',
        ]);
    }

    public function test_peserta_can_submit_task_with_file_only(): void
    {
        $response = $this->actingAs($this->peserta)
            ->post(route('peserta.kelas.tugas.submit', [$this->kelas, $this->tugas]), [
                'file' => UploadedFile::fake()->create('jawaban.pdf', 256, 'application/pdf'),
            ]);

        $response->assertRedirect(route('peserta.kelas.tugas.show', [$this->kelas, $this->tugas]));

        $submission = TugasSubmission::where('tugas_id', $this->tugas->id)
            ->where('peserta_id', $this->peserta->id)
            ->first();

        $this->assertNotNull($submission);
        $this->assertNotNull($submission->file);
        $this->assertNull($submission->komentar);
        $this->assertTrue(Storage::disk('public')->exists($submission->file));
    }
}
