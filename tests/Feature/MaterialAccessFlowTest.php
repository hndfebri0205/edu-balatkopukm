<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\User;
use App\Services\MaterialAccessService;

class MaterialAccessFlowTest extends TestCase
{
    public function test_default_flow_attendance_pretest_materials()
    {
        $kelas = Kelas::factory()->create();
        $user = User::factory()->create();

        KelasEnrollment::create([
            'kelas_id' => $kelas->id,
            'peserta_id' => $user->id,
            'terdaftar_pada' => now(),
        ]);

        $quiz = Quiz::create([
            'kelas_id' => $kelas->id,
            'judul' => 'Pretest',
            'tipe' => 'pretest',
        ]);

        $service = new MaterialAccessService();

        $this->assertFalse($service->canAccessMaterials($user, $kelas));

        $service->markAttendanceCompleted($user, $kelas);
        $this->assertTrue($service->canAccessPretest($user, $kelas));

        $service->markPretestCompleted($user, $kelas, $quiz);
        $this->assertTrue($service->canAccessMaterials($user, $kelas));
    }

    public function test_customized_flow_disable_attendance_pretest_posttest()
    {
        $kelas = Kelas::factory()->create([
            'learning_flow' => [
                'attendance' => false,
                'pretest' => false,
                'posttest' => false,
            ],
        ]);

        $user = User::factory()->create();

        KelasEnrollment::create([
            'kelas_id' => $kelas->id,
            'peserta_id' => $user->id,
            'terdaftar_pada' => now(),
        ]);

        $m1 = Materi::factory()->create([
            'kelas_id' => $kelas->id,
            'judul' => 'Materi 1',
        ]);

        $d1 = Materi::factory()->create([
            'kelas_id' => $kelas->id,
            'judul' => 'Diskusi: Topic 1',
        ]);

        $service = new MaterialAccessService();

        $this->assertTrue($service->canAccessMaterials($user, $kelas));

        $this->assertFalse($service->canAccessDiscussion($user, $kelas));

        $service->recordMaterialViewed($user, $kelas, $m1);
        $this->assertTrue($service->canAccessDiscussion($user, $kelas));

        $this->assertFalse($service->canAccessAssignments($user, $kelas));
        $service->markEvaluationSubmitted($user, $kelas);
        $this->assertTrue($service->canAccessAssignments($user, $kelas));
    }
}
