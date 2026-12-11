<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\LearningProgress;
use App\Models\Materi;
use App\Models\MaterialAccessLog;
use App\Models\Program;
use App\Models\Quiz;
use App\Models\Tugas;
use App\Models\TugasSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitoringStagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $mentor;
    private User $pesertaA;
    private User $pesertaB;
    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
        $this->mentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);
        $this->pesertaA = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta A', 'email_verified_at' => now()]);
        $this->pesertaB = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta B', 'email_verified_at' => now()]);

        $program = Program::create([
            'nama' => 'Program Monitoring Test',
            'deskripsi' => 'Pengujian monitoring 7 tahapan',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Monitoring 7 Tahap',
            'deskripsi' => 'Kelas pengujian',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 2,
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->pesertaA->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->pesertaB->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        // Stage 1: Presensi
        $absensi = Absensi::create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
            'mulai' => now()->subHour(),
            'selesai' => now()->addHour(),
            'status' => 'aktif',
        ]);

        // Stage 2 & 5: Quizzes (Pretest & Post Test)
        $pretest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Pretest',
            'tipe' => 'pretest',
            'status' => 'aktif',
        ]);

        $posttest = Quiz::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Post Test',
            'tipe' => 'posttest',
            'status' => 'aktif',
        ]);

        // Stage 3 & 4: Materis (Learning Material & Discussion)
        $materi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Materi Bab 1',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        $diskusi = Materi::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Diskusi: Tanya Jawab Bab 1',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 2,
        ]);

        // Stage 7: Tugas
        $tugas = Tugas::create([
            'kelas_id' => $this->kelas->id,
            'judul' => 'Tugas Praktik 1',
            'deadline' => now()->addDay(),
            'status' => 'aktif',
        ]);

        // Setup Peserta A: completed 3 stages (Presensi, Pretest, Materi) -> 3 / 7 = 43%
        LearningProgress::create([
            'peserta_id' => $this->pesertaA->id,
            'kelas_id' => $this->kelas->id,
            'attendance_completed_at' => now(),
            'pretest_completed_at' => now(),
            'material_completed_at' => now(),
            'posttest_completed_at' => null,
            'evaluation_submitted_at' => null,
        ]);

        // Setup Peserta B: completed all 7 stages -> 7 / 7 = 100%
        LearningProgress::create([
            'peserta_id' => $this->pesertaB->id,
            'kelas_id' => $this->kelas->id,
            'attendance_completed_at' => now(),
            'pretest_completed_at' => now(),
            'material_completed_at' => now(),
            'posttest_completed_at' => now(),
            'evaluation_submitted_at' => now(),
        ]);

        // Discussion log for Peserta B
        MaterialAccessLog::create([
            'peserta_id' => $this->pesertaB->id,
            'materi_id' => $diskusi->id,
            'kelas_id' => $this->kelas->id,
            'viewed_at' => now(),
        ]);

        // Assignment submission for Peserta B
        TugasSubmission::create([
            'peserta_id' => $this->pesertaB->id,
            'tugas_id' => $tugas->id,
            'komentar' => 'Selesai tugas',
            'submitted_at' => now(),
        ]);
    }

    public function test_admin_monitoring_displays_all_seven_stages_and_correct_percentages(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $this->kelas->id]));

        $response->assertOk();

        // 7 Stage Column Headers
        $response->assertSee('Presensi');
        $response->assertSee('Pretest');
        $response->assertSee('Materi');
        $response->assertSee('Diskusi');
        $response->assertSee('Post Test');
        $response->assertSee('Evaluasi');
        $response->assertSee('Tugas');

        // Peserta A should have 43% (3/7 stages)
        $response->assertSee('43%');
        // Peserta B should have 100% (7/7 stages)
        $response->assertSee('100%');
    }

    public function test_completed_or_lulus_enrollment_status_awards_full_progress(): void
    {
        $graduatedPeserta = User::factory()->create(['role' => 'peserta', 'email_verified_at' => now()]);
        KelasEnrollment::create([
            'peserta_id' => $graduatedPeserta->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $this->kelas));

        $response->assertOk();
        $this->assertEquals(100, $response->viewData('studentsProgress')->firstWhere('peserta.id', $graduatedPeserta->id)['percentage']);
    }

    public function test_each_stage_completion_flag_and_indicators_render_accurately(): void
    {
        $response = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $this->kelas));

        $students = $response->viewData('studentsProgress');

        $progA = $students->firstWhere('peserta.id', $this->pesertaA->id);
        $this->assertTrue($progA['attendance_done']);
        $this->assertTrue($progA['pretest_done']);
        $this->assertTrue($progA['material_done']);
        $this->assertFalse($progA['discussion_done']);
        $this->assertFalse($progA['posttest_done']);
        $this->assertFalse($progA['evaluation_done']);
        $this->assertFalse($progA['assignment_done']);
        $this->assertEquals(43, $progA['percentage']);

        $progB = $students->firstWhere('peserta.id', $this->pesertaB->id);
        $this->assertTrue($progB['attendance_done']);
        $this->assertTrue($progB['pretest_done']);
        $this->assertTrue($progB['material_done']);
        $this->assertTrue($progB['discussion_done']);
        $this->assertTrue($progB['posttest_done']);
        $this->assertTrue($progB['evaluation_done']);
        $this->assertTrue($progB['assignment_done']);
        $this->assertEquals(100, $progB['percentage']);
    }

    public function test_mentor_monitoring_displays_all_seven_stages_and_correct_percentages(): void
    {
        $response = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $this->kelas));

        $response->assertOk();

        // 7 Stage indicators in subtitle & table
        $response->assertSee('Dari 7 tahap pembelajaran');
        $response->assertSee('Presensi · Pretest · Materi · Diskusi · Post Test · Evaluasi · Tugas');

        // 7 Stage Column Headers
        $response->assertSee('Presensi');
        $response->assertSee('Pretest');
        $response->assertSee('Materi');
        $response->assertSee('Diskusi');
        $response->assertSee('Post Test');
        $response->assertSee('Evaluasi');
        $response->assertSee('Tugas');

        // Check progress percentage display
        $response->assertSee('43%');
        $response->assertSee('100%');
    }

    public function test_mentor_cannot_view_monitoring_of_another_mentor_class(): void
    {
        $otherMentor = User::factory()->create(['role' => 'mentor', 'email_verified_at' => now()]);

        $response = $this->actingAs($otherMentor)
            ->get(route('mentor.monitoring.show', $this->kelas));

        $response->assertForbidden();
    }

    public function test_empty_class_renders_properly_with_colspan_nine(): void
    {
        $emptyKelas = Kelas::create([
            'program_id' => $this->kelas->program_id,
            'nama' => 'Kelas Kosong',
            'deskripsi' => 'Tanpa peserta',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 10,
            'peserta_terdaftar' => 0,
            'status' => 'aktif',
        ]);

        $responseAdmin = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $emptyKelas->id]));
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('colspan="9"', false);

        $responseMentor = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $emptyKelas));
        $responseMentor->assertOk();
        $responseMentor->assertSee('colspan="9"', false);
    }

    public function test_peserta_kelas_index_progress_show_sync_with_admin_and_mentor_monitoring(): void
    {
        $pesertaBaru = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Baru', 'email_verified_at' => now()]);
        KelasEnrollment::create([
            'peserta_id' => $pesertaBaru->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        // Second class with customized flow (skips attendance, pretest, posttest)
        $kelasRingkas = Kelas::create([
            'program_id' => $this->kelas->program_id,
            'nama' => 'Kelas Ringkas',
            'deskripsi' => 'Tanpa pretest & posttest',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 20,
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
            'peserta_id' => $pesertaBaru->id,
            'kelas_id' => $kelasRingkas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);
        $materiRingkas = Materi::create([
            'kelas_id' => $kelasRingkas->id,
            'judul' => 'Materi Ringkas 1',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        // Brand-new participant sees 0% (NOT hardcoded 65%/100%/40%/45%)
        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.index'))
            ->assertOk()
            ->assertSee('0% Selesai')
            ->assertDontSee('65% Selesai')
            ->assertDontSee('100% Selesai');

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.progress'))
            ->assertOk()
            ->assertSee('0% Selesai')
            ->assertDontSee('65% Selesai')
            ->assertDontSee('45% Selesai');

        // Complete materi in Kelas Ringkas (1 of 2 applicable stages: Materi + Evaluasi => 50%)
        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.materi.view', [$kelasRingkas, $materiRingkas]))
            ->assertRedirect();

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasRingkas))
            ->assertOk()
            ->assertSee('50% Selesai');

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.index'))
            ->assertOk()
            ->assertSee('50% Selesai');

        $adminResp = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $kelasRingkas->id]))
            ->assertOk();
        $this->assertEquals(50, $adminResp->viewData('participantsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['percentage']);

        $mentorResp = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $kelasRingkas))
            ->assertOk();
        $this->assertEquals(50, $mentorResp->viewData('studentsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['percentage']);

        // Complete Evaluasi in Kelas Ringkas => 2/2 => 100% across all 3 roles
        $this->actingAs($pesertaBaru)
            ->post(route('peserta.kelas.evaluasi.submit', $kelasRingkas))
            ->assertRedirect();

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasRingkas))
            ->assertOk()
            ->assertSee('100% Selesai');

        $adminAfter = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $kelasRingkas->id]))
            ->assertOk();
        $this->assertEquals(100, $adminAfter->viewData('participantsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['percentage']);

        $mentorAfter = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $kelasRingkas))
            ->assertOk();
        $this->assertEquals(100, $mentorAfter->viewData('studentsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['percentage']);

        // Adding a new material resets material completion back to 50% across peserta, admin, and mentor
        $this->actingAs($this->mentor)
            ->post(route('mentor.kelas.materi.store', $kelasRingkas), [
                'judul' => 'Materi Ringkas 2',
                'isi' => 'Materi tambahan',
                'pertemuan' => 2,
                'tipe' => 'artikel',
            ])
            ->assertRedirect();

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasRingkas))
            ->assertOk()
            ->assertSee('50% Selesai');

        $adminReset = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $kelasRingkas->id]))
            ->assertOk();
        $this->assertEquals(50, $adminReset->viewData('participantsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['percentage']);
    }

    public function test_material_delete_move_discussion_skip_and_attendance_sync_edge_cases(): void
    {
        $pesertaBaru = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Edge', 'email_verified_at' => now()]);
        $kelasEdge = Kelas::create([
            'program_id' => $this->kelas->program_id,
            'nama' => 'Kelas Edge Cases',
            'deskripsi' => 'Uji edge cases',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 20,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => true,
                'pretest' => true,
                'materials' => true,
                'discussion' => true,
                'posttest' => true,
                'evaluation' => false,
            ],
        ]);
        KelasEnrollment::create([
            'peserta_id' => $pesertaBaru->id,
            'kelas_id' => $kelasEdge->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        // Empty optional stages & skipped evaluation must not show "Selesai" or "Terkirim" in accordions
        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasEdge))
            ->assertOk()
            ->assertSee('Dilewati')
            ->assertDontSee('Terkirim')
            ->assertDontSee('65% Selesai');

        // Approving a pending attendance record sets submitted_at and marks attendance done
        $absensi = Absensi::create([
            'kelas_id' => $kelasEdge->id,
            'pertemuan' => 1,
            'mulai' => now()->subHour(),
            'selesai' => now()->addHour(),
            'status' => 'aktif',
        ]);
        $detail = AbsensiDetail::create([
            'absensi_id' => $absensi->id,
            'peserta_id' => $pesertaBaru->id,
            'status' => 'pending',
        ]);
        $this->actingAs($this->mentor)
            ->post(route('mentor.absensi.approve', [$absensi, $detail]))
            ->assertRedirect();

        $adminAfterApprove = $this->actingAs($this->admin)
            ->get(route('admin.laporan.index', ['kelas_id' => $kelasEdge->id]))
            ->assertOk();
        $this->assertTrue($adminAfterApprove->viewData('participantsProgress')->firstWhere('peserta.id', $pesertaBaru->id)['attendance_done']);

        // Rejecting attendance clears attendance_done and updates peserta UI
        $this->actingAs($this->mentor)
            ->post(route('mentor.absensi.reject', [$absensi, $detail]))
            ->assertRedirect();

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasEdge))
            ->assertOk()
            ->assertSee('Presensi Ditolak')
            ->assertDontSee('Sudah Hadir');

        // Discussion view works even when materials stage is disabled
        $kelasDiskusiOnly = Kelas::create([
            'program_id' => $this->kelas->program_id,
            'nama' => 'Kelas Diskusi Saja',
            'deskripsi' => 'Tanpa materi wajib',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 10,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => false,
                'discussion' => true,
                'posttest' => false,
                'evaluation' => false,
            ],
        ]);
        KelasEnrollment::create([
            'peserta_id' => $pesertaBaru->id,
            'kelas_id' => $kelasDiskusiOnly->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);
        $diskusi = Materi::create([
            'kelas_id' => $kelasDiskusiOnly->id,
            'judul' => 'Diskusi: Mandiri',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.materi.view', [$kelasDiskusiOnly, $diskusi]))
            ->assertRedirect();

        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.show', $kelasDiskusiOnly))
            ->assertOk()
            ->assertSee('100% Selesai');

        // Deleting the only material resets material_done & material_applicable
        $kelasHapus = Kelas::create([
            'program_id' => $this->kelas->program_id,
            'nama' => 'Kelas Hapus Materi',
            'deskripsi' => 'Uji hapus materi',
            'mentor_id' => $this->mentor->id,
            'kapasitas' => 10,
            'peserta_terdaftar' => 1,
            'status' => 'aktif',
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'materials' => true,
                'discussion' => false,
                'posttest' => false,
                'evaluation' => true,
            ],
        ]);
        KelasEnrollment::create([
            'peserta_id' => $pesertaBaru->id,
            'kelas_id' => $kelasHapus->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);
        $materiSatu = Materi::create([
            'kelas_id' => $kelasHapus->id,
            'judul' => 'Materi Satu',
            'pertemuan' => 1,
            'tipe' => 'artikel',
            'urutan' => 1,
        ]);
        $this->actingAs($pesertaBaru)
            ->get(route('peserta.kelas.materi.view', [$kelasHapus, $materiSatu]))
            ->assertRedirect();

        $this->actingAs($this->mentor)
            ->delete(route('mentor.kelas.materi.destroy', [$kelasHapus, $materiSatu]))
            ->assertRedirect();

        $mentorAfterDelete = $this->actingAs($this->mentor)
            ->get(route('mentor.monitoring.show', $kelasHapus))
            ->assertOk();
        $edgeRow = $mentorAfterDelete->viewData('studentsProgress')->firstWhere('peserta.id', $pesertaBaru->id);
        $this->assertFalse($edgeRow['material_done']);
        $this->assertFalse($edgeRow['material_applicable']);
        $this->assertEquals(0, $edgeRow['percentage']);
    }
}
