<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTasksTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_task()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.tugas.store'), [
            'kelas_id' => $kelas->id,
            'judul' => 'Tugas Test',
            'deadline' => now()->addDays(7)->toDateString(),
            'nilai_maksimal' => 50,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('admin.tugas.index'));
        $this->assertDatabaseHas('tugas', ['judul' => 'Tugas Test']);
    }

    public function test_admin_can_bulk_delete_tasks()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tasks = Tugas::factory()->count(3)->create();

        $ids = $tasks->pluck('id')->toArray();

        $response = $this->actingAs($admin)->post(route('admin.tugas.bulk-destroy'), ['ids' => $ids]);

        $response->assertRedirect(route('admin.tugas.index'));
        foreach ($ids as $id) {
            $this->assertDatabaseMissing('tugas', ['id' => $id]);
        }
    }
}
