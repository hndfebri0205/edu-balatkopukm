<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\User;
use App\Services\MaterialAccessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialAccessPertemuan extends TestCase
{
    use RefreshDatabase;

    private MaterialAccessService $service;

    private User $peserta;

    private User $mentor;

    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MaterialAccessService;

        $this->mentor = User::factory()->create(['role' => 'mentor']);
        $this->peserta = User::factory()->create(['role' => 'peserta']);

        $this->kelas = Kelas::factory()->create(['mentor_id' => $this->mentor->id]);

        // Enroll peserta in kelas
        KelasEnrollment::factory()->create([
            'kelas_id' => $this->kelas->id,
            'peserta_id' => $this->peserta->id,
        ]);
    }

    public function test_peserta_can_access_material_if_submitted_attendance_for_same_pertemuan(): void
    {
        // Create attendance session for pertemuan 1
        $absensi = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Create attendance detail with submission
        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        // Create material for pertemuan 1
        $materi = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Peserta should be able to access material
        $this->assertTrue($this->service->canAccessMaterialByPertemuan($this->peserta, $materi, $this->kelas));
    }

    public function test_peserta_cannot_access_material_if_not_submitted_attendance(): void
    {
        // Create material for pertemuan 1 WITHOUT creating attendance
        $materi = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Peserta should NOT be able to access material
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($this->peserta, $materi, $this->kelas));
    }

    public function test_peserta_cannot_access_higher_pertemuan_if_only_submitted_lower_pertemuan(): void
    {
        // Create and submit attendance for pertemuan 1
        $absensi1 = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi1->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        // Create material for pertemuan 2
        $materi2 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 2,
        ]);

        // Peserta should NOT be able to access pertemuan 2 material
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($this->peserta, $materi2, $this->kelas));
    }

    public function test_get_accessible_pertemuan_returns_correct_list(): void
    {
        // Create and submit attendance for pertemuan 1 and 3
        $absensi1 = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        $absensi3 = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 3,
        ]);

        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi1->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi3->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        $accessiblePertemuan = $this->service->getAccessiblePertemuan($this->peserta, $this->kelas);

        $this->assertCount(2, $accessiblePertemuan);
        $this->assertContains(1, $accessiblePertemuan);
        $this->assertContains(3, $accessiblePertemuan);
    }

    public function test_peserta_cannot_access_if_not_enrolled(): void
    {
        // Create another peserta NOT enrolled in this class
        $otherPeserta = User::factory()->create(['role' => 'peserta']);

        // Create material
        $materi = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Other peserta should not be able to access
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($otherPeserta, $materi, $this->kelas));
    }

    public function test_multiple_students_have_independent_access_status(): void
    {
        $peserta2 = User::factory()->create(['role' => 'peserta']);

        KelasEnrollment::factory()->create([
            'kelas_id' => $this->kelas->id,
            'peserta_id' => $peserta2->id,
        ]);

        // Create attendance for pertemuan 1
        $absensi = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // Only first peserta submits attendance
        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        // Create material for pertemuan 1
        $materi = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        // First peserta can access
        $this->assertTrue($this->service->canAccessMaterialByPertemuan($this->peserta, $materi, $this->kelas));

        // Second peserta cannot access
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($peserta2, $materi, $this->kelas));
    }

    public function test_peserta_can_access_all_lower_pertemuan_materials_if_submitted_higher_pertemuan(): void
    {
        // Create and submit attendance for pertemuan 3
        $absensi3 = Absensi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 3,
        ]);

        AbsensiDetail::factory()->create([
            'absensi_id' => $absensi3->id,
            'peserta_id' => $this->peserta->id,
            'submitted_at' => now(),
        ]);

        // Create materials for pertemuan 1, 2, and 3
        $materi1 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        $materi2 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 2,
        ]);

        $materi3 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 3,
        ]);

        // Peserta can access materials up to and including pertemuan 3
        $this->assertTrue($this->service->canAccessMaterialByPertemuan($this->peserta, $materi1, $this->kelas));
        $this->assertTrue($this->service->canAccessMaterialByPertemuan($this->peserta, $materi2, $this->kelas));
        $this->assertTrue($this->service->canAccessMaterialByPertemuan($this->peserta, $materi3, $this->kelas));
    }

    public function test_peserta_with_no_attendance_cannot_access_any_material(): void
    {
        // Create materials for various pertemuan without creating attendance
        $materi1 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 1,
        ]);

        $materi2 = Materi::factory()->create([
            'kelas_id' => $this->kelas->id,
            'pertemuan' => 2,
        ]);

        // Peserta cannot access any materials
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($this->peserta, $materi1, $this->kelas));
        $this->assertFalse($this->service->canAccessMaterialByPertemuan($this->peserta, $materi2, $this->kelas));

        // Accessible pertemuan should be empty
        $this->assertEmpty($this->service->getAccessiblePertemuan($this->peserta, $this->kelas));
    }
}
