<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Program;
use App\Models\User;
use App\Services\MaterialAccessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $mentor;

    private User $peserta1;

    private User $peserta2;

    private Program $program;

    private Kelas $kelas;

    private Absensi $absensi;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-04-27 06:00:00');
        Storage::fake('public');

        // Create test users
        $this->mentor = User::factory()->create(['role' => 'mentor']);
        $this->peserta1 = User::factory()->create(['role' => 'peserta']);
        $this->peserta2 = User::factory()->create(['role' => 'peserta']);

        // Create program and class
        $this->program = Program::create([
            'nama' => 'Program Uji',
            'deskripsi' => 'Program untuk testing',
        ]);

        $this->kelas = Kelas::create([
            'program_id' => $this->program->id,
            'nama' => 'Kelas Uji',
            'deskripsi' => 'Deskripsi kelas uji',
            'mentor_id' => $this->mentor->id,
            'mulai' => now()->subDay(),
            'selesai' => now()->addDay(),
            'kapasitas' => 30,
            'peserta_terdaftar' => 2,
            'status' => 'aktif',
        ]);

        // Enroll students
        KelasEnrollment::create([
            'peserta_id' => $this->peserta1->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        KelasEnrollment::create([
            'peserta_id' => $this->peserta2->id,
            'kelas_id' => $this->kelas->id,
            'terdaftar_pada' => now(),
            'status' => 'aktif',
        ]);

        $this->absensi = Absensi::create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
            'deskripsi' => 'Sesi presensi testing',
            'mulai' => now()->subHour(),
            'selesai' => now()->addHour(),
            'deadline' => '07:00:00',
            'status' => 'aktif',
        ]);

        AbsensiDetail::create([
            'absensi_id' => $this->absensi->id,
            'peserta_id' => $this->peserta1->id,
            'status' => 'pending',
        ]);

        AbsensiDetail::create([
            'absensi_id' => $this->absensi->id,
            'peserta_id' => $this->peserta2->id,
            'status' => 'pending',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test]
    public function mentor_can_create_attendance_session(): void
    {
        $this->actingAs($this->mentor);

        $response = $this->post(route('mentor.absensi.store'), [
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
            'deskripsi' => 'Test attendance session',
            'mulai' => now()->format('Y-m-d H:i'),
            'selesai' => now()->addHours(1)->format('Y-m-d H:i'),
            'status' => 'aktif',
            'deadline' => '07:00:00',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('absensis', [
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Verify detail records were created for all enrolled students
        $this->assertDatabaseHas('absensi_details', [
            'peserta_id' => $this->peserta1->id,
        ]);
        $this->assertDatabaseHas('absensi_details', [
            'peserta_id' => $this->peserta2->id,
        ]);
    }

    #[Test]
    public function mentor_can_update_attendance_session_using_edit_form_values(): void
    {
        $this->actingAs($this->mentor);

        $newStart = now()->addDay()->startOfHour();
        $newEnd = (clone $newStart)->addHour();

        $response = $this->put(route('mentor.absensi.update', $this->absensi), [
            'mulai' => $newStart->format('Y-m-d\TH:i'),
            'selesai' => $newEnd->format('Y-m-d\TH:i'),
            'deskripsi' => 'Sesi presensi diperbarui',
            'status' => 'aktif',
            'deadline' => '07:00:00',
        ]);

        $response->assertRedirect(route('mentor.absensi.show', $this->absensi));
        $response->assertSessionHas('success');

        $this->absensi->refresh();

        $this->assertSame('Sesi presensi diperbarui', $this->absensi->deskripsi);
        $this->assertSame('07:00', $this->absensi->deadline);
        $this->assertTrue($this->absensi->mulai->equalTo($newStart));
        $this->assertTrue($this->absensi->selesai->equalTo($newEnd));
    }

    #[Test]
    public function student_can_submit_attendance_before_deadline(): void
    {
        // Set deadline to future time (7 AM)
        $this->absensi->update(['deadline' => '07:00:00']);

        $this->actingAs($this->peserta1);

        $response = $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ]);

        $response->assertRedirect(route('peserta.absensi.index'));

        // Verify attendance detail was updated
        $detail = AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->first();

        $this->assertNotNull($detail->submitted_at);
        $this->assertEquals('approved', $detail->status);
    }

    #[Test]
    public function student_cannot_submit_attendance_twice(): void
    {
        // Create a detail record that's already submitted
        AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->update(['submitted_at' => now(), 'status' => 'approved']);

        $this->actingAs($this->peserta1);

        $response = $this->get(route('peserta.absensi.create', $this->absensi));

        $response->assertRedirect(route('peserta.absensi.index'));
        $response->assertSessionHas('error');
    }

    #[Test]
    public function mentor_can_view_attendance_records(): void
    {
        $this->actingAs($this->mentor);

        $response = $this->get(route('mentor.absensi.show', $this->absensi));

        $response->assertStatus(200);
        $response->assertViewHas('details');
    }

    #[Test]
    public function mentor_can_approve_attendance(): void
    {
        $detail = AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->first();

        $this->actingAs($this->mentor);

        $response = $this->post(route('mentor.absensi.approve', [$this->absensi, $detail]));

        $response->assertRedirect();

        $detail->refresh();
        $this->assertEquals('approved', $detail->status);
        $this->assertEquals($this->mentor->id, $detail->submitted_by);
    }

    #[Test]
    public function mentor_can_reject_attendance(): void
    {
        $detail = AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->first();

        $this->actingAs($this->mentor);

        $response = $this->post(route('mentor.absensi.reject', [$this->absensi, $detail]));

        $response->assertRedirect();

        $detail->refresh();
        $this->assertEquals('rejected', $detail->status);
    }

    #[Test]
    public function mentor_can_manually_mark_present_only_after_deadline(): void
    {
        // Set selesai to past time to close attendance window
        $this->absensi->update(['selesai' => now()->subMinute()]);

        $detail = AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->first();

        $this->actingAs($this->mentor);

        $response = $this->post(route('mentor.absensi.mark-present', [$this->absensi, $detail]));

        $response->assertRedirect();

        $detail->refresh();
        $this->assertEquals('approved', $detail->status);
        $this->assertNotNull($detail->submitted_at);
        $this->assertFalse($detail->image_proof);
    }

    #[Test]
    public function material_access_service_denies_access_when_deadline_passed_and_not_submitted(): void
    {
        // Close attendance window by setting selesai to past time
        $this->absensi->update(['selesai' => now()->subMinute()]);

        $service = app(MaterialAccessService::class);
        $canAccess = $service->canAccessMaterial($this->peserta1, $this->kelas);

        // Materials stay locked even after deadline if student never submitted attendance
        $this->assertFalse($canAccess);
    }

    #[Test]
    public function material_access_service_denies_access_when_within_deadline_and_not_submitted(): void
    {
        $this->absensi->update(['deadline' => '07:00:00']); // Deadline in future

        $service = app(MaterialAccessService::class);
        $canAccess = $service->canAccessMaterial($this->peserta1, $this->kelas);

        $this->assertFalse($canAccess);
    }

    #[Test]
    public function material_access_service_allows_access_when_submitted_before_deadline(): void
    {
        AbsensiDetail::where('absensi_id', $this->absensi->id)
            ->where('peserta_id', $this->peserta1->id)
            ->update(['submitted_at' => now()]);

        $this->absensi->update(['deadline' => '07:00:00']); // Deadline in future

        $service = app(MaterialAccessService::class);
        $canAccess = $service->canAccessMaterial($this->peserta1, $this->kelas);

        $this->assertTrue($canAccess);
    }

    #[Test]
    public function unauthenticated_user_cannot_submit_attendance(): void
    {
        $response = $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ]);

        $response->assertRedirect(route('login'));
    }

    #[Test]
    public function student_not_enrolled_cannot_submit_attendance(): void
    {
        $otherStudent = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($otherStudent);

        $response = $this->post(route('peserta.absensi.store'), [
            'absensi_id' => $this->absensi->id,
        ]);

        $response->assertStatus(403);
    }
}
