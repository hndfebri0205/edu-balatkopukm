<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMaterialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_material()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.materials.store'), [
            'kelas_id' => $kelas->id,
            'judul' => 'Materi Test',
            'isi' => 'Isi materi test',
            'pertemuan' => 1,
            'tipe' => 'video',
        ]);

        $response->assertRedirect(route('admin.materials.index'));
        $this->assertDatabaseHas('materis', ['judul' => 'Materi Test']);
    }

    public function test_admin_can_bulk_delete_materials()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $materials = Materi::factory()->count(3)->create();

        $ids = $materials->pluck('id')->toArray();

        $response = $this->actingAs($admin)->post(route('admin.materials.bulk-destroy'), ['ids' => $ids]);

        $response->assertRedirect(route('admin.materials.index'));
        foreach ($ids as $id) {
            $this->assertDatabaseMissing('materis', ['id' => $id]);
        }
    }
}
