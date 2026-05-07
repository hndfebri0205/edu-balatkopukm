<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleFeatureCoverageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_reports_page_and_exports(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Total User');

        $usersExport = $this->actingAs($admin)->get(route('admin.reports.export-users'));
        $usersExport->assertOk()->assertDownload();
        $this->assertStringContainsString(
            'Nama',
            $usersExport->streamedContent(),
        );

        $classesExport = $this->actingAs($admin)->get(route('admin.reports.export-classes'));
        $classesExport->assertOk()->assertDownload();
        $this->assertStringContainsString(
            'Kelas,Program,Mentor,Status',
            $classesExport->streamedContent(),
        );
    }

    public function test_mentor_can_access_class_pages_and_create_quiz_and_discussion(): void
    {
        $mentor = User::factory()->create([
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);
        $program = Program::create([
            'nama' => 'Program Mentor',
            'deskripsi' => 'Program untuk pengujian mentor.',
        ]);
        $kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Mentor Test',
            'deskripsi' => 'Kelas untuk menguji fitur mentor.',
            'mentor_id' => $mentor->id,
            'kapasitas' => 20,
            'peserta_terdaftar' => 0,
            'status' => 'aktif',
        ]);

        $this->actingAs($mentor)
            ->get(route('mentor.kelas.index'))
            ->assertOk();

        $this->actingAs($mentor)
            ->get(route('mentor.kelas.create'))
            ->assertOk();

        $this->actingAs($mentor)
            ->get(route('mentor.kelas.show', $kelas))
            ->assertOk()
            ->assertSee('Kelas Mentor Test');

        $this->actingAs($mentor)
            ->post(route('mentor.kelas.quiz.store', $kelas), [
                'judul' => 'Quiz Dasar',
                'deskripsi' => 'Quiz untuk mengecek fitur mentor.',
                'waktu_pengerjaan' => 30,
                'nilai_maksimal' => 100,
                'mulai' => now()->addDay()->format('Y-m-d H:i'),
                'selesai' => now()->addDay()->addHours(2)->format('Y-m-d H:i'),
                'status' => 'aktif',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('quizzes', [
            'kelas_id' => $kelas->id,
            'judul' => 'Quiz Dasar',
            'status' => 'aktif',
        ]);

        $this->actingAs($mentor)
            ->post(route('mentor.kelas.diskusi.store', $kelas), [
                'topik' => 'diskusi kelas',
                'isi' => 'Topik diskusi untuk peserta kelas.',
                'pertemuan' => 1,
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('materis', [
            'kelas_id' => $kelas->id,
            'judul' => 'Diskusi: Diskusi Kelas',
            'tipe' => 'artikel',
        ]);
    }

    public function test_peserta_can_join_class_and_open_peserta_pages(): void
    {
        $mentor = User::factory()->create([
            'role' => 'mentor',
            'email_verified_at' => now(),
        ]);
        $peserta = User::factory()->create([
            'role' => 'peserta',
            'email_verified_at' => now(),
        ]);
        $program = Program::create([
            'nama' => 'Program Peserta',
            'deskripsi' => 'Program untuk pengujian peserta.',
        ]);
        $kelas = Kelas::create([
            'program_id' => $program->id,
            'nama' => 'Kelas Peserta Test',
            'deskripsi' => 'Kelas aktif untuk peserta bergabung.',
            'mentor_id' => $mentor->id,
            'kapasitas' => 20,
            'peserta_terdaftar' => 0,
            'status' => 'aktif',
        ]);

        $this->actingAs($peserta)
            ->post(route('peserta.kelas.join'), [
                'kode_kelas' => $kelas->kode_kelas,
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('kelas_enrollments', [
            'kelas_id' => $kelas->id,
            'peserta_id' => $peserta->id,
            'status' => 'aktif',
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk();

        $this->actingAs($peserta)
            ->get(route('peserta.jadwal'))
            ->assertOk();

        $this->actingAs($peserta)
            ->get(route('peserta.progress'))
            ->assertOk();

        $this->actingAs($peserta)
            ->get(route('peserta.sertifikat'))
            ->assertOk();

        $this->actingAs($peserta)
            ->get(route('peserta.announcements.index'))
            ->assertOk();
    }
}
